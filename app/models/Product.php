<?php
class Product
{
    /** Build a list query with optional filters. */
    public static function query(array $filters = []): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.is_active = 1';
        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= ' AND p.category_id = ?';
            $params[] = (int) $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= ' AND (p.name LIKE ? OR p.short_desc LIKE ? OR p.description LIKE ?)';
            $like = '%' . $filters['search'] . '%';
            array_push($params, $like, $like, $like);
        }

        if (!empty($filters['featured'])) {
            $sql .= ' AND p.is_featured = 1';
        }

        switch ($filters['sort'] ?? 'newest') {
            case 'price_asc':  $sql .= ' ORDER BY p.price ASC';  break;
            case 'price_desc': $sql .= ' ORDER BY p.price DESC'; break;
            case 'name':       $sql .= ' ORDER BY p.name ASC';   break;
            case 'rating':     $sql .= ' ORDER BY p.rating DESC';break;
            default:           $sql .= ' ORDER BY p.created_at DESC, p.id DESC';
        }

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int) $filters['limit'];
        }

        return Database::all($sql, $params);
    }

    public static function featured(int $limit = 8): array
    {
        return self::query(['featured' => true, 'limit' => $limit]);
    }

    public static function newest(int $limit = 8): array
    {
        return self::query(['sort' => 'newest', 'limit' => $limit]);
    }

    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM products WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::first(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1',
            [$slug]
        );
    }

    public static function related(array $product, int $limit = 4): array
    {
        return Database::all(
            'SELECT * FROM products
             WHERE is_active = 1 AND id <> ? AND category_id <=> ?
             ORDER BY RAND() LIMIT ' . (int) $limit,
            [$product['id'], $product['category_id']]
        );
    }

    /** Parse a CSV column into a trimmed array. */
    public static function list(?string $csv): array
    {
        if (!$csv) return [];
        return array_values(array_filter(array_map('trim', explode(',', $csv))));
    }

    public static function gallery(array $product): array
    {
        $images = self::list($product['gallery'] ?? '');
        if (!$images && !empty($product['image'])) {
            $images = [$product['image']];
        }
        return $images;
    }

    /* ---- admin ---- */

    public static function allAdmin(): array
    {
        return Database::all(
            'SELECT p.*, c.name AS category_name
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC, p.id DESC'
        );
    }

    public static function create(array $d): int
    {
        return Database::insert(
            'INSERT INTO products
             (category_id,name,slug,sku,short_desc,description,price,compare_price,stock,image,gallery,sizes,colors,is_featured,is_new,is_active)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $d['category_id'] ?: null, $d['name'], $d['slug'], $d['sku'] ?? null,
                $d['short_desc'] ?? null, $d['description'] ?? null,
                $d['price'], $d['compare_price'] ?: null, (int)$d['stock'],
                $d['image'] ?? null, $d['gallery'] ?? null, $d['sizes'] ?? null,
                $d['colors'] ?? null, (int)!empty($d['is_featured']),
                (int)!empty($d['is_new']), (int)!empty($d['is_active']),
            ]
        );
    }

    public static function update(int $id, array $d): void
    {
        Database::run(
            'UPDATE products SET
             category_id=?,name=?,slug=?,sku=?,short_desc=?,description=?,price=?,compare_price=?,stock=?,image=?,gallery=?,sizes=?,colors=?,is_featured=?,is_new=?,is_active=?
             WHERE id=?',
            [
                $d['category_id'] ?: null, $d['name'], $d['slug'], $d['sku'] ?? null,
                $d['short_desc'] ?? null, $d['description'] ?? null,
                $d['price'], $d['compare_price'] ?: null, (int)$d['stock'],
                $d['image'] ?? null, $d['gallery'] ?? null, $d['sizes'] ?? null,
                $d['colors'] ?? null, (int)!empty($d['is_featured']),
                (int)!empty($d['is_new']), (int)!empty($d['is_active']), $id,
            ]
        );
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM products WHERE id = ?', [$id]);
    }
}
