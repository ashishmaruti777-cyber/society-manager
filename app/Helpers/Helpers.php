<?php
/**
 * Helper functions and a base utility class.
 */
class Helpers
{
    public static function escape(?string $str): string
    {
        return htmlspecialchars((string) $str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public static function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    public static function baseUrl(string $path = ''): string
    {
        $config = require __DIR__ . '/../Config/config.php';
        return rtrim($config['app']['url'], '/') . '/' . ltrim($path, '/');
    }

    public static function asset(string $path): string
    {
        $url = self::baseUrl(ltrim($path, '/'));
        $fullPath = __DIR__ . '/../../public/' . ltrim($path, '/');
        $mtime = file_exists($fullPath) ? filemtime($fullPath) : time();
        return $url . '?v=' . $mtime;
    }

    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = self::generateToken();
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string) $token);
    }

    public static function log(string $message, string $level = 'info'): void
    {
        $config = require __DIR__ . '/../Config/config.php';
        $dir = $config['paths']['storage'] . '/logs';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
        file_put_contents($dir . '/app.log', $line, FILE_APPEND);
    }

    public static function formatCurrency(float $amount): string
    {
        return '₹' . number_format($amount, 2);
    }

    public static function sanitizeInput($value)
    {
        if (is_array($value)) {
            return array_map([self::class, 'sanitizeInput'], $value);
        }
        return trim(strip_tags((string) $value));
    }
}
