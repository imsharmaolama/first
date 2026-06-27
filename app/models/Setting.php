<?php
class Setting
{
    private static ?array $cache = null;

    private static function load(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            try {
                foreach (Database::all('SELECT `key`,`value` FROM settings') as $row) {
                    self::$cache[$row['key']] = $row['value'];
                }
            } catch (Throwable $e) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::load()[$key] ?? $default;
    }

    public static function all(): array
    {
        return self::load();
    }

    public static function set(string $key, ?string $value): void
    {
        Database::run(
            'INSERT INTO settings (`key`,`value`) VALUES (?,?)
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
        self::$cache = null;
    }

    public static function subscribe(string $email): void
    {
        Database::run(
            'INSERT IGNORE INTO subscribers (email) VALUES (?)',
            [$email]
        );
    }

    public static function message(string $name, string $email, ?string $subject, string $body): void
    {
        Database::run(
            'INSERT INTO messages (name,email,subject,body) VALUES (?,?,?,?)',
            [$name, $email, $subject, $body]
        );
    }
}
