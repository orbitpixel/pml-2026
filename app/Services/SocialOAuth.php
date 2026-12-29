<?php
declare(strict_types=1);
namespace App\Services;

use App\Core\Env;
use RuntimeException;

final class SocialOAuth
{
    private const PROVIDERS = [
        'google' => ['label'=>'Google', 'auth'=>'https://accounts.google.com/o/oauth2/v2/auth', 'token'=>'https://oauth2.googleapis.com/token', 'jwks'=>'https://www.googleapis.com/oauth2/v3/certs', 'userinfo'=>'https://openidconnect.googleapis.com/v1/userinfo', 'issuers'=>['https://accounts.google.com','accounts.google.com']],
        'linkedin' => ['label'=>'LinkedIn', 'auth'=>'https://www.linkedin.com/oauth/v2/authorization', 'token'=>'https://www.linkedin.com/oauth/v2/accessToken', 'jwks'=>'https://www.linkedin.com/oauth/openid/jwks', 'userinfo'=>'https://api.linkedin.com/v2/userinfo', 'issuers'=>['https://www.linkedin.com']],
    ];
    private const TTL = 600;

    public static function settings(string $provider): ?array
    {
        if (!isset(self::PROVIDERS[$provider])) { return null; }
        $prefix = 'OAUTH_' . strtoupper($provider);
        $id = trim((string) Env::get($prefix . '_CLIENT_ID', ''));
        $secret = trim((string) Env::get($prefix . '_CLIENT_SECRET', ''));
        $callback = url('/auth/social/' . $provider . '/callback');
        $scheme = parse_url($callback, PHP_URL_SCHEME);
        $host = parse_url($callback, PHP_URL_HOST);
        $local = $scheme === 'http' && in_array($host, ['localhost','127.0.0.1'], true);
        if (!Env::bool($prefix . '_ENABLED') || $id === '' || $secret === ''
            || ($scheme !== 'https' && !$local) || !extension_loaded('curl') || !extension_loaded('openssl')) { return null; }
        return self::PROVIDERS[$provider] + ['id'=>$id,'secret'=>$secret,'callback'=>$callback];
    }

    public static function enabled(): array
    {
        $providers = [];
        foreach (self::PROVIDERS as $key => $p) {
            if (self::settings($key) !== null) { $providers[$key] = $p['label']; }
        }
        return $providers;
    }

    public static function begin(string $provider, array $config, array &$session): string
    {
        $state = bin2hex(random_bytes(32));
        $nonce = bin2hex(random_bytes(32));
        $verifier = self::b64(random_bytes(48));
        unset($session['social_pending']);
        $session['social_oauth'] = ['provider'=>$provider,'state'=>$state,'nonce'=>$nonce,'verifier'=>$verifier,'expires'=>time()+self::TTL];
        $params = ['response_type'=>'code','client_id'=>$config['id'],'redirect_uri'=>$config['callback'],'scope'=>'openid profile email','state'=>$state];
        // Google supports S256 PKCE and nonce. LinkedIn uses its documented confidential web-client flow.
        if ($provider === 'google') {
            $params += ['nonce'=>$nonce,'code_challenge'=>self::b64(hash('sha256',$verifier,true)),'code_challenge_method'=>'S256'];
        }
        return $config['auth'].'?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    public static function consume(string $provider, mixed $state, array &$session): array
    {
        $flow = $session['social_oauth'] ?? null;
        unset($session['social_oauth']);
        if (!is_array($flow) || $flow['provider'] !== $provider || $flow['expires'] < time()
            || !is_string($state) || !hash_equals($flow['state'], $state)) {
            throw new RuntimeException('Invalid or expired sign-in request.');
        }
        return $flow;
    }

    public static function identity(string $provider, array $config, array $flow, string $code): array
    {
        $params = ['grant_type'=>'authorization_code','code'=>$code,'client_id'=>$config['id'],'client_secret'=>$config['secret'],'redirect_uri'=>$config['callback']];
        if ($provider === 'google') { $params['code_verifier'] = $flow['verifier']; }
        $token = self::request($config['token'], $params);
        if (!is_string($token['id_token'] ?? null) || !is_string($token['access_token'] ?? null)
            || $token['access_token'] === '' || preg_match('/[\r\n]/', $token['access_token'])) { throw new RuntimeException('Incomplete token response.'); }
        $claims = self::verifyToken($token['id_token'], self::request($config['jwks'])['keys'] ?? [], $config['issuers'], $config['id'], $provider === 'google' ? $flow['nonce'] : null);
        $profile = self::request($config['userinfo'], null, $token['access_token']);
        return self::profile($claims, $profile);
    }

    public static function profile(array $claims, array $profile): array
    {
        $sub = $claims['sub'] ?? null;
        $email = $profile['email'] ?? null;
        if (!is_string($sub) || $sub === '' || strlen($sub) > 255 || $sub !== ($profile['sub'] ?? null)
            || !is_string($email) || strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || ($profile['email_verified'] ?? false) !== true
            || (isset($claims['email']) && (!is_string($claims['email']) || strcasecmp($claims['email'], $email) !== 0))
            || (isset($claims['email_verified']) && $claims['email_verified'] !== true)) {
            throw new RuntimeException('A verified email address is required for social sign-in.');
        }
        $name = is_string($profile['name'] ?? null) ? mb_substr(trim($profile['name']), 0, 100) : '';
        return ['subject'=>$sub,'email'=>strtolower($email),'name'=>$name];
    }

    /** Validate a signed RS256 ID token against a key from the fixed provider JWKS endpoint. */
    public static function verifyToken(string $jwt, array $keys, array $issuers, string $clientId, ?string $nonce): array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3 || strlen($jwt) > 32768) { throw new RuntimeException('Invalid ID token.'); }
        [$h,$p,$s] = $parts;
        $head = json_decode(self::decode($h), true, 16, JSON_THROW_ON_ERROR);
        $claim = json_decode(self::decode($p), true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($head) || !is_array($claim) || ($head['alg'] ?? null) !== 'RS256'
            || !is_string($head['kid'] ?? null) || isset($head['crit'])) { throw new RuntimeException('Invalid ID token header.'); }
        $valid = false;
        foreach ($keys as $key) {
            if (!is_array($key) || ($key['kid'] ?? null) !== $head['kid'] || ($key['kty'] ?? null) !== 'RSA'
                || ($key['alg'] ?? 'RS256') !== 'RS256' || ($key['use'] ?? 'sig') !== 'sig'
                || !is_string($key['n'] ?? null) || !is_string($key['e'] ?? null)) { continue; }
            $pem = self::rsaPem(self::decode($key['n']), self::decode($key['e']));
            if (openssl_verify($h.'.'.$p,self::decode($s),$pem,OPENSSL_ALGO_SHA256) === 1) { $valid=true; break; }
        }
        $now = time();
        $aud = $claim['aud'] ?? null;
        $audienceOk = $aud === $clientId || (is_array($aud) && in_array($clientId,$aud,true));
        if (!$valid || !in_array($claim['iss'] ?? null, $issuers, true) || !$audienceOk
            || ((is_array($aud) && count($aud)>1) && ($claim['azp'] ?? null) !== $clientId)
            || (isset($claim['azp']) && $claim['azp'] !== $clientId)
            || !is_int($claim['exp'] ?? null) || $claim['exp'] <= $now
            || !is_int($claim['iat'] ?? null) || $claim['iat'] > $now+60 || $claim['iat'] < $now-900
            || (isset($claim['nbf']) && (!is_int($claim['nbf']) || $claim['nbf'] > $now+60))
            || ($nonce !== null && (!is_string($claim['nonce'] ?? null) || !hash_equals($nonce,$claim['nonce'])))) {
            throw new RuntimeException('ID token validation failed.');
        }
        return $claim;
    }

    private static function b64(string $value): string { return rtrim(strtr(base64_encode($value), '+/', '-_'), '='); }
    private static function decode(string $value): string
    {
        if ($value === '' || !preg_match('/^[A-Za-z0-9_-]+$/D',$value)) { throw new RuntimeException('Invalid token encoding.'); }
        $decoded = base64_decode(strtr($value,'-_','+/'),true);
        if ($decoded === false || self::b64($decoded) !== $value) { throw new RuntimeException('Invalid token encoding.'); }
        return $decoded;
    }
    private static function der(int $tag, string $value): string
    {
        $len = strlen($value);
        if ($len < 128) { return chr($tag).chr($len).$value; }
        $n = ltrim(pack('N',$len),"\0");
        return chr($tag).chr(128+strlen($n)).$n.$value;
    }
    private static function integer(string $v): string
    {
        $v = ltrim($v,"\0");
        if ($v === '') { throw new RuntimeException('Invalid RSA key.'); }
        if (ord($v[0]) >= 128) { $v = "\0".$v; }
        return self::der(2,$v);
    }
    private static function rsaPem(string $n, string $e): string
    {
        if (strlen($n)<256 || strlen($n)>1024 || strlen($e)>8) { throw new RuntimeException('Invalid RSA key.'); }
        $rsa=self::der(48,self::integer($n).self::integer($e));
        $spki=self::der(48,hex2bin('300d06092a864886f70d0101010500').self::der(3,"\0".$rsa));
        return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($spki),64,"\n")."-----END PUBLIC KEY-----\n";
    }

    private static function request(string $url, ?array $post=null, ?string $bearer=null): array
    {
        $ch = curl_init($url);
        if ($ch === false) { throw new RuntimeException('Provider connection failed.'); }
        $headers = ['Accept: application/json'];
        if ($post !== null) { $headers[]='Content-Type: application/x-www-form-urlencoded'; }
        if ($bearer !== null) { $headers[]='Authorization: Bearer '.$bearer; }
        $body='';
        if (!curl_setopt_array($ch, [CURLOPT_HTTPHEADER=>$headers,CURLOPT_FOLLOWLOCATION=>false,
            CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>12,
            CURLOPT_WRITEFUNCTION=>static function ($ch,string $chunk) use (&$body): int { if (strlen($body)+strlen($chunk)>262144) { return 0; } $body.=$chunk; return strlen($chunk); }])) { curl_close($ch); throw new RuntimeException('Provider connection failed.'); }
        if ($post !== null) { curl_setopt($ch,CURLOPT_POST,true); curl_setopt($ch,CURLOPT_POSTFIELDS,http_build_query($post,'','&',PHP_QUERY_RFC3986)); }
        try { $ok=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE); }
        finally { curl_close($ch); }
        if ($ok===false || $status!==200) { throw new RuntimeException('Provider connection failed.'); }
        $json=json_decode($body,true,32,JSON_THROW_ON_ERROR);
        if (!is_array($json)) { throw new RuntimeException('Invalid provider response.'); }
        return $json;
    }
}
