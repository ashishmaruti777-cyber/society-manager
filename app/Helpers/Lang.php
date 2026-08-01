<?php
/**
 * Localization helper supporting English, Hindi, Gujarati.
 */
class Lang
{
    private static array $catalog = [];
    private static string $locale = 'en';

    public static function load(string $locale): void
    {
        self::$locale = in_array($locale, ['en', 'hi', 'gu'], true) ? $locale : 'en';
        $file = __DIR__ . "/../lang/" . self::$locale . ".php";
        self::$catalog = file_exists($file) ? require $file : [];
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function get(string $key, array $replace = []): string
    {
        $str = self::$catalog[$key] ?? $key;
        foreach ($replace as $k => $v) {
            $str = str_replace(":$k", (string) $v, $str);
        }
        return $str;
    }
}
