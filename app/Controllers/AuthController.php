<?php
/**
 * Authentication controller: login, logout, forgot password, OTP, 2FA.
 */
class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            Helpers::redirect(Helpers::baseUrl('dashboard'));
        }
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function login(array $params): void
    {
        $email = $this->input('email');
        $password = $_POST['password'] ?? '';
        $otp = $this->input('otp');

        if (Auth::attempt($email, $password)) {
            $user = Auth::user();
            // Two-factor if enabled
            if (!empty($user['twofa_secret'])) {
                if (empty($otp)) {
                    $_SESSION['pending_2fa'] = $user['id'];
                    $this->view('auth/login', ['title' => 'Login', 'requireOtp' => true, 'email' => $email]);
                    return;
                }
                if (!Auth::verifyTwoFactor($otp)) {
                    $this->view('auth/login', ['title' => 'Login', 'error' => 'Invalid 2FA code.', 'requireOtp' => true, 'email' => $email]);
                    return;
                }
            }
            Database::update('users', ['last_login' => date('Y-m-d H:i:s')], ['id' => $user['id']]);
            Helpers::redirect(Helpers::baseUrl('dashboard'));
        }
        $this->view('auth/login', ['title' => 'Login', 'error' => 'Invalid credentials.']);
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect(Helpers::baseUrl('login'));
    }

    public function forgotForm(): void
    {
        $this->view('auth/forgot', ['title' => 'Forgot Password']);
    }

    public function forgot(array $params): void
    {
        $email = $this->input('email');
        $user = Database::fetch("SELECT id FROM users WHERE email = ? AND deleted_at IS NULL", [$email]);
        if ($user) {
            $otp = Auth::sendOtp($email);
            $_SESSION['reset_email'] = $email;
            // Demo: show OTP on screen
            $this->view('auth/reset', ['title' => 'Reset Password', 'demoOtp' => $otp, 'success' => 'OTP sent. (Demo OTP shown below)']);
        } else {
            $this->view('auth/forgot', ['title' => 'Forgot Password', 'error' => 'No account found with that email.']);
        }
    }

    public function reset(array $params): void
    {
        $email = $_SESSION['reset_email'] ?? $this->input('email');
        $otp = $this->input('otp');
        $password = $_POST['password'] ?? '';
        if (Auth::verifyOtp($email, $otp)) {
            Database::update('users', ['password' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])], ['email' => $email]);
            $this->view('auth/login', ['title' => 'Login', 'success' => 'Password reset successful. Please login.']);
        } else {
            $this->view('auth/reset', ['title' => 'Reset Password', 'error' => 'Invalid or expired OTP.']);
        }
    }

    public function otpLoginForm(): void
    {
        $this->view('auth/otp_login', ['title' => 'OTP Login']);
    }

    public function otpLogin(array $params): void
    {
        $email = $this->input('email');
        $otp = $this->input('otp');
        if (empty($_SESSION['otp_sent_to']) || $_SESSION['otp_sent_to'] !== $email) {
            $sent = Auth::sendOtp($email);
            $_SESSION['otp_sent_to'] = $email;
            $this->view('auth/otp_login', ['title' => 'OTP Login', 'email' => $email, 'demoOtp' => $sent, 'success' => 'OTP sent (demo shown).']);
            return;
        }
        if (Auth::verifyOtp($email, $otp)) {
            $user = Database::fetch("SELECT * FROM users WHERE email = ? AND deleted_at IS NULL", [$email]);
            Auth::loginAs($user);
            Helpers::redirect(Helpers::baseUrl('dashboard'));
        }
        $this->view('auth/otp_login', ['title' => 'OTP Login', 'email' => $email, 'error' => 'Invalid OTP.']);
    }
}
