<?php
class Category
{
    public static function all(): array
    {
        return Database::all('SELECT * FROM categories ORDER BY position ASC, name ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM categories WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::first('SELECT * FROM categories WHERE slug = ?', [$slug]);
    }

    public static function withCounts(): array
    {
        return Database::all(
            'SELECT c.*, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
             GROUP BY c.id
             ORDER BY c.position ASC, c.name ASC'
        );
    }

    public static function create(array $d): int
    {
        return Database::insert(
            'INSERT INTO categories (name, slug, description, image, icon, position)
             VALUES (?,?,?,?,?,?)',
            [$d['name'], $d['slug'], $d['description'] ?? null, $d['image'] ?? null,
             $d['icon'] ?? null, (int)($d['position'] ?? 0)]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM categories WHERE id = ?', [$id]);
    }
}
