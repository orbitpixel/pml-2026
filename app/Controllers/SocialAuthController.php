<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, Controller, Validator};
use App\Models\User;
use App\Services\{SocialOAuth, SocialAccounts, ActivityLog, NotificationService, Recaptcha};
use Throwable;

final class SocialAuthController extends Controller
{
    private function privateResponse(): void
    {
        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');
        header('X-Robots-Tag: noindex, nofollow');
    }

    public function start(string $provider): void
    {
        $this->privateResponse();
        $config=SocialOAuth::settings($provider);
        if ($config===null) { $this->fail('Social sign-in is not available. Please use email and password.'); }
        redirect(SocialOAuth::begin($provider,$config,$_SESSION));
    }

    public function callback(string $provider): void
    {
        $this->privateResponse();
        if (Auth::check()) {
            unset($_SESSION['social_oauth'],$_SESSION['social_pending']);
            redirect(Auth::homeFor(Auth::user()));
        }
        unset($_SESSION['social_pending']);
        try {
            $flow=SocialOAuth::consume($provider,$_GET['state'] ?? null,$_SESSION);
            $config=SocialOAuth::settings($provider);
            $code=$_GET['code'] ?? null;
            if ($config===null || isset($_GET['error']) || !is_string($code) || $code==='' || strlen($code)>4096) {
                $this->fail('Social sign-in was cancelled or is unavailable. Please try again.');
            }
            $identity=SocialOAuth::identity($provider,$config,$flow,$code);
            $user=SocialAccounts::find($provider,$identity['subject']);
            if ($user!==null) {
                if (!SocialAccounts::allowed($user)) { $this->fail('This sign-in is not available. Please contact support.'); }
                $this->loginUser($user,false);
            }
            if (User::findByEmail($identity['email'])) {
                $this->fail('If you already have an account, use your original sign-in method or reset your password. Social accounts are not automatically linked.');
            }
            $_SESSION['social_pending']=['provider'=>$provider,'identity'=>$identity,'expires'=>time()+600];
            redirect('/auth/social/complete');
        } catch (Throwable) {
            // Never log provider tokens, returned profile data, or raw errors to users.
            $this->fail('Social sign-in could not be completed. Please try again or use email and password.');
        }
    }

    private function pending(): array
    {
        $pending=$_SESSION['social_pending'] ?? null;
        if (!is_array($pending) || $pending['expires']<time() || SocialOAuth::settings($pending['provider'])===null) {
            unset($_SESSION['social_pending']);
            $this->fail('Your sign-in request expired. Please start again.');
        }
        return $pending;
    }

    public function completeForm(): void
    {
        $this->privateResponse();
        $pending=$this->pending();
        $this->view('auth/social-complete',['title'=>'Complete your registration','identity'=>$pending['identity'],'providerLabel'=>SocialOAuth::enabled()[$pending['provider']]]);
    }

    public function complete(): void
    {
        $this->privateResponse();
        $pending=$this->pending();
        $name=$this->post('name'); $phone=$this->post('phone');
        $errors=[];
        if ($name==='' || mb_strlen($name)>100) { $errors['name']='Enter your name (max 100 characters).'; }
        if (!Validator::phone($phone)) { $errors['phone']='Phone must be 10 to 15 digits, numbers only.'; }
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) { $errors['captcha']=Recaptcha::errorMessage(); }
        if ($errors) {
            set_errors($errors);
            $_SESSION['_old']=['name'=>$name,'phone'=>$phone];
            redirect('/auth/social/complete');
        }
        unset($_SESSION['social_pending']);
        try {
            $user=SocialAccounts::create($pending['provider'],$pending['identity'],$name,$phone);
        } catch (Throwable) {
            $this->fail('Account creation could not be completed. Please use your original sign-in method or try again.');
        }
        $this->loginUser($user,true);
    }

    private function loginUser(array $user, bool $created): never
    {
        unset($_SESSION['social_oauth'],$_SESSION['social_pending']);
        if (!SocialAccounts::allowed($user)) { $this->fail('This sign-in is not available. Please contact support.'); }
        User::clearFailedLogins((int)$user['id']);
        Auth::login($user);
        ActivityLog::log((int)$user['id'],$created ? 'registered via social sign-in' : 'social login');
        if ($created) { NotificationService::welcome($user); flash('success','Welcome! Your account has been created.'); }
        $intended=$_SESSION['intended'] ?? null;
        unset($_SESSION['intended']);
        if (is_string($intended) && safe_path($intended,'')!=='' && !str_starts_with($intended,'/admin') && !str_starts_with($intended,'/auth/social')) { redirect($intended); }
        redirect('/account');
    }

    private function fail(string $message): never
    {
        unset($_SESSION['social_oauth'],$_SESSION['social_pending']);
        flash('danger',$message);
        redirect('/login');
    }
}
