<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        return Database::first('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function create(string $name, string $email, string $password, ?string $phone = null): int
    {
        return Database::insert(
            'INSERT INTO users (name, email, password, phone) VALUES (?,?,?,?)',
            [$name, $email, password_hash($password, PASSWORD_BCRYPT), $phone]
        );
    }

    public static function all(): array
    {
        return Database::all(
            'SELECT u.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.total),0) AS lifetime
             FROM users u LEFT JOIN orders o ON o.user_id = u.id
             GROUP BY u.id ORDER BY u.created_at DESC'
        );
    }
}

class Admin
{
    public static function findByEmail(string $email): ?array
    {
        return Database::first('SELECT * FROM admins WHERE email = ?', [$email]);
    }
}
