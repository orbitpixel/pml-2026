<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth, Controller, Database as DB, Validator};
use App\Models\User;
use App\Services\{ActivityLog, NotificationService, Recaptcha};
use PDOException;

final class AuthController extends Controller
{
    public function registerForm(): void { $this->view('auth/register', ['title' => 'Create account']); }

    public function register(): void
    {
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) {
            set_errors(['captcha' => Recaptcha::errorMessage()]);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'g-recaptcha-response']);
            redirect('/register');
        }
        $d = ['name' => $this->post('name'), 'email' => strtolower($this->post('email')), 'phone' => $this->post('phone')];
        $pw = (string) ($_POST['password'] ?? ''); $pw2 = (string) ($_POST['password_confirmation'] ?? '');
        $err = [];
        if ($d['name'] === '' || mb_strlen($d['name']) > 100) { $err['name'] = 'Enter your name (max 100 characters).'; }
        if (!Validator::email($d['email'])) { $err['email'] = 'Enter a valid email address.'; }
        elseif (User::findByEmail($d['email'])) { $err['email'] = 'This email is already registered.'; }
        if (!Validator::phone($d['phone'])) { $err['phone'] = 'Phone must be 10 to 15 digits, numbers only.'; }
        if ($e = Validator::password($pw)) { $err['password'] = $e; }
        elseif ($pw !== $pw2) { $err['password_confirmation'] = 'Passwords do not match.'; }
        if ($err) { set_errors($err); $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'g-recaptcha-response']); redirect('/register'); }

        try { $id = User::create($d + ['password' => $pw, 'role' => 'user']); }   // role is never taken from user input
        catch (\PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) { set_errors(['email' => 'This email is already registered.']); $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'g-recaptcha-response']); redirect('/register'); }
            throw $e;
        }
        $user = User::find($id);
        Auth::login($user);
        ActivityLog::log($id, 'registered');
        NotificationService::welcome($user);
        flash('success', 'Welcome! Your account has been created.');
        $this->afterLogin($user);
    }

    public function loginForm(): void { $this->view('auth/login', ['title' => 'Log in']); }

    public function login(): void
    {
        if (!Recaptcha::verify($_POST['g-recaptcha-response'] ?? null)) {
            set_errors(['captcha' => Recaptcha::errorMessage()]);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'g-recaptcha-response']);
            redirect('/login');
        }
        $email = strtolower($this->post('email')); $pw = (string) ($_POST['password'] ?? '');
        $generic = 'Invalid email or password.';
        $user = Validator::email($email) ? User::findByEmail($email) : null;

        if ($user && User::isLocked($user)) {
            $mins = max(1, (int) ceil((strtotime($user['locked_until']) - time()) / 60));
            flash('danger', "Too many failed attempts. Please try again in {$mins} minute(s).");
            redirect('/login');
        }
        $hash = $user['password_hash'] ?? password_hash('dummy-password', PASSWORD_DEFAULT); // keeps timing similar for unknown emails
        $ok = password_verify($pw, $hash) && $user !== null;
        if (!$ok) {
            if ($user && User::recordFailedLogin((int) $user['id'])) { ActivityLog::log((int) $user['id'], 'login locked after 5 failed attempts'); }
            flash('danger', $generic);
            $this->remember(['password', 'password_confirmation', 'current_password', '_csrf', 'g-recaptcha-response']);
            redirect('/login');
        }
        if ($user['status'] === 'blocked') { flash('danger', 'Your account has been blocked. Please contact support.'); redirect('/login'); }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) { User::setPassword((int) $user['id'], $pw); }
        User::clearFailedLogins((int) $user['id']);
        Auth::login($user);
        ActivityLog::log((int) $user['id'], 'login');
        $this->afterLogin($user);
    }

    private function afterLogin(array $user): never
    {
        $intended = $_SESSION['intended'] ?? null; unset($_SESSION['intended']);
        $home = Auth::homeFor($user);
        if ($intended && safe_path($intended, '') !== '' && ($user['role'] === 'admin' ? str_starts_with($intended, '/admin') : !str_starts_with($intended, '/admin'))) { redirect($intended); }
        redirect($home);
    }

    public function logout(): void
    {
        ActivityLog::log(Auth::id(), 'logout');
        Auth::logout();
        redirect('/login');
    }

    public function forgotForm(): void { $this->view('auth/forgot', ['title' => 'Forgot password']); }

    public function forgot(): void
    {
        $email = strtolower($this->post('email'));
        $user = Validator::email($email) ? User::findByEmail($email) : null;
        if ($user && $user['status'] === 'active') {
            $recent = (int) DB::value('SELECT COUNT(*) FROM password_resets WHERE user_id=? AND created_at > (NOW() - INTERVAL 1 HOUR)', [$user['id']]);
            if ($recent < 3) {
                $token = bin2hex(random_bytes(32));
                DB::run('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$user['id']]);
                DB::run('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?,?,?)', [$user['id'], hash('sha256', $token), date('Y-m-d H:i:s', time() + 3600)]);
                NotificationService::passwordReset($user, url('/reset-password/' . $token));
                ActivityLog::log((int) $user['id'], 'password reset requested');
            }
        }
        flash('success', 'If that email is registered, a reset link has been sent. It is valid for 1 hour.'); // same message either way
        redirect('/login');
    }

    private function validReset(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) { return null; }
        return DB::one('SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()', [hash('sha256', $token)]);
    }

    public function resetForm(string $token): void
    {
        if (!$this->validReset($token)) { flash('danger', 'This reset link is invalid or has expired. Please request a new one.'); redirect('/forgot-password'); }
        $this->view('auth/reset', ['title' => 'Reset password', 'token' => $token]);
    }

    public function reset(string $token): void
    {
        $row = $this->validReset($token);
        if (!$row) { flash('danger', 'This reset link is invalid or has expired. Please request a new one.'); redirect('/forgot-password'); }
        $pw = (string) ($_POST['password'] ?? ''); $pw2 = (string) ($_POST['password_confirmation'] ?? '');
        $e = Validator::password($pw) ?? ($pw !== $pw2 ? 'Passwords do not match.' : null);
        if ($e) { set_errors(['password' => $e]); redirect('/reset-password/' . $token); }
        DB::transaction(function () use ($row, $pw) {
            User::setPassword((int) $row['user_id'], $pw);
            DB::run('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$row['user_id']]);
        });
        ActivityLog::log((int) $row['user_id'], 'password reset completed');
        flash('success', 'Your password has been reset. Please log in.');
        redirect('/login');
    }
}
