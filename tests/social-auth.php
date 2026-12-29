<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/bootstrap.php';
use App\Services\{SocialOAuth, SocialAccounts};
use App\Core\Database as DB;
use App\Models\User;

function ok(bool $condition,string $message): void {
    if (!$condition) { throw new RuntimeException($message); }
    echo "PASS $message\n";
}
function rejected(callable $fn,string $message): void {
    try { $fn(); } catch (Throwable) { ok(true,$message); return; }
    throw new RuntimeException('Expected rejection: '.$message);
}
function b64(string $v): string { return rtrim(strtr(base64_encode($v),'+/','-_'),'='); }
function jwt(array $claim,$key,array $header=['alg'=>'RS256','kid'=>'test']): string {
    $input=b64(json_encode($header,JSON_THROW_ON_ERROR)).'.'.b64(json_encode($claim,JSON_THROW_ON_ERROR));
    openssl_sign($input,$signature,$key,OPENSSL_ALGO_SHA256);
    return $input.'.'.b64($signature);
}
$session=[];
$config=['id'=>'test-client','callback'=>'https://example.test/auth/social/google/callback','auth'=>'https://accounts.google.com/o/oauth2/v2/auth'];
$target=SocialOAuth::begin('google',$config,$session);
parse_str(parse_url($target,PHP_URL_QUERY),$query);
ok($query['code_challenge_method']==='S256' && $query['nonce']===$session['social_oauth']['nonce'] && $query['code_challenge']===b64(hash('sha256',$session['social_oauth']['verifier'],true)),'Google authorization uses PKCE and nonce');
$state=$query['state'];
$flow=SocialOAuth::consume('google',$state,$session);
ok($flow['state']===$state,'valid state consumed');
rejected(fn()=>SocialOAuth::consume('google',$state,$session),'callback replay');
SocialOAuth::begin('google',$config,$session);
rejected(fn()=>SocialOAuth::consume('linkedin',$session['social_oauth']['state'],$session),'provider mix-up');
SocialOAuth::begin('google',$config,$session);
$session['social_oauth']['expires']=time()-1;
rejected(fn()=>SocialOAuth::consume('google',$session['social_oauth']['state'],$session),'expired state');
SocialOAuth::begin('google',$config,$session);
rejected(fn()=>SocialOAuth::consume('google',['bad'],$session),'array state rejected');
$key=openssl_pkey_new(['private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA]);
$rsa=openssl_pkey_get_details($key)['rsa'];
$jwks=[['kid'=>'test','kty'=>'RSA','alg'=>'RS256','n'=>b64($rsa['n']),'e'=>b64($rsa['e'])]];
$claims=['iss'=>'https://accounts.google.com','aud'=>'test-client','exp'=>time()+300,'iat'=>time(),'nonce'=>'nonce','sub'=>'stable-sub','email'=>'test@example.test','email_verified'=>true];
$verify=fn($token)=>SocialOAuth::verifyToken($token,$jwks,['https://accounts.google.com'],'test-client','nonce');
ok($verify(jwt($claims,$key))===$claims,'signed token validated');
foreach (['aud'=>'wrong','iss'=>'https://wrong.test','exp'=>time()-1,'nonce'=>'wrong','iat'=>time()+10000,'azp'=>'wrong'] as $field=>$bad) {
    rejected(fn()=>$verify(jwt(array_replace($claims,[$field=>$bad]),$key)),'reject invalid '.$field);
}
rejected(fn()=>$verify(jwt($claims,$key,['alg'=>'none','kid'=>'test'])),'reject unsigned algorithm');
rejected(fn()=>$verify(jwt($claims,openssl_pkey_new(['private_key_bits'=>2048,'private_key_type'=>OPENSSL_KEYTYPE_RSA]))),'reject forged signature');
$linked=array_replace($claims,['iss'=>'https://www.linkedin.com','aud'=>'linkedin-client']);
unset($linked['nonce']);
ok(SocialOAuth::verifyToken(jwt($linked,$key),$jwks,['https://www.linkedin.com'],'linkedin-client',null)===$linked,'LinkedIn signed ID token validated');
$p=['sub'=>'stable-sub','email'=>'test@example.test','email_verified'=>true,'name'=>'Test User'];
ok(SocialOAuth::profile($claims,$p)['subject']==='stable-sub','verified matching UserInfo accepted');
foreach (['sub'=>'different','email_verified'=>false,'email'=>'another@example.test'] as $k=>$v) {
    rejected(fn()=>SocialOAuth::profile($claims,array_replace($p,[$k=>$v])),'reject UserInfo '.$k);
}
$missing=$p; unset($missing['email_verified']);
rejected(fn()=>SocialOAuth::profile($claims,$missing),'missing email verification rejected');
ok(SocialOAuth::settings('instagram')===null,'unsupported provider is disabled');
if (getenv('SOCIAL_TEST_DB')==='1') {
    // Disposable CI database only; no mail is sent.
    $id=['subject'=>'sub-'.bin2hex(random_bytes(8)),'email'=>bin2hex(random_bytes(8)).'@example.test','name'=>'Fixture'];
    $u=SocialAccounts::create('google',$id,'Fixture','9876543210');
    ok($u['role']==='user' && $u['phone']==='9876543210','social registration creates customer with required phone');
    ok((int)SocialAccounts::find('google',$id['subject'])['id']===(int)$u['id'],'stable subject resolves same customer');
    rejected(fn()=>SocialAccounts::create('linkedin',$id,'Fixture','9876543210'),'matching email never auto-links');
    $different=$id; $different['email']='different-'.$id['email'];
    rejected(fn()=>SocialAccounts::create('google',$different,'Fixture','9876543210'),'duplicate subject rejected');
    ok(User::findByEmail($different['email'])===null,'duplicate subject leaves no extra user');
    User::setStatus((int)$u['id'],'blocked');
    ok(!SocialAccounts::allowed(SocialAccounts::find('google',$id['subject'])),'blocked account cannot sign in');
    DB::run("UPDATE users SET status='active',locked_until=? WHERE id=?",[date('Y-m-d H:i:s',time()+900),$u['id']]);
    ok(!SocialAccounts::allowed(User::find((int)$u['id'])),'locked account cannot sign in');
    DB::run('DELETE FROM users WHERE id=?',[$u['id']]);
    ok(SocialAccounts::find('google',$id['subject'])===null,'user deletion removes social identity');
}
