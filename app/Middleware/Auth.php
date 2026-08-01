<?php
/**
 * Authentication and session management.
 */
class Auth
{
    public static function startSession(): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        if (session_status() === PHP_SESSION_NONE) {
            session_name($config['session']['name']);
            ini_set('session.gc_maxlifetime', $config['session']['lifetime']);
            session_start();
        }
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::fetch(
            "SELECT * FROM users WHERE email = ? AND status = 'active' AND deleted_at IS NULL",
            [$email]
        );
        if (!$user || !password_verify($password, $user['password'])) {
            self::recordLoginAttempt($email, false);
            return false;
        }
        self::recordLoginAttempt($email, true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
        AuditLog::write('login', 'users', $user['id'], 'User logged in');
        return true;
    }

    public static function loginAs(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        if (empty($_SESSION['user'])) {
            $_SESSION['user'] = Database::fetch("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
        }
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function logout(): void
    {
        if (self::check()) {
            AuditLog::write('logout', 'users', self::id(), 'User logged out');
        }
        session_unset();
        session_destroy();
    }

    public static function verifyTwoFactor(string $code): bool
    {
        $user = self::user();
        if (!$user || empty($user['twofa_secret'])) {
            return false;
        }
        return self::verifyTotp($user['twofa_secret'], $code);
    }

    private static function verifyTotp(string $secret, string $code): bool
    {
        // Simplified time-based OTP window check (±1 step of 30s).
        $time = floor(time() / 30);
        for ($i = -1; $i <= 1; $i++) {
            if (hash_equals(self::totpAt($secret, $time + $i), $code)) {
                return true;
            }
        }
        return false;
    }

    private static function totpAt(string $secret, int $counter): string
    {
        $key = base32_decode($secret);
        $msg = pack('J', $counter);
        $hash = hash_hmac('sha1', $msg, $key, true);
        $offset = ord($hash[19]) & 0xf;
        $bin = (ord($hash[$offset]) & 0x7f) << 24
             | (ord($hash[$offset + 1]) & 0xff) << 16
             | (ord($hash[$offset + 2]) & 0xff) << 8
             | (ord($hash[$offset + 3]) & 0xff);
        return str_pad((string) ($bin % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private static function recordLoginAttempt(string $email, bool $success): void
    {
        Database::insert('login_history', [
            'email'     => $email,
            'ip'        => $_SERVER['REMOTE_ADDR'] ?? '',
            'success'   => $success ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function sendOtp(string $email): string
    {
        $otp = (string) random_int(100000, 999999);
        Database::insert('otp_tokens', [
            'email'      => $email,
            'otp'        => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at' => date('Y-m-d H:i:s', time() + 600),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        // In production, send via email/SMS. Here we return for demo.
        return $otp;
    }

    public static function verifyOtp(string $email, string $otp): bool
    {
        $row = Database::fetch(
            "SELECT * FROM otp_tokens WHERE email = ? AND used = 0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1",
            [$email]
        );
        if (!$row) {
            return false;
        }
        if (password_verify($otp, $row['otp'])) {
            Database::update('otp_tokens', ['used' => 1], ['id' => $row['id']]);
            return true;
        }
        return false;
    }
}

function base32_decode(string $str): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $bits = '';
    foreach (str_split($str) as $c) {
        $bits .= str_pad(decbin(strpos($alphabet, $c)), 5, '0', STR_PAD_LEFT);
    }
    $out = '';
    foreach (str_split($bits, 8) as $b) {
        if (strlen($b) === 8) {
            $out .= chr(bindec($b));
        }
    }
    return $out;
}
