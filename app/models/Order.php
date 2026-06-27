<?php
class Order
{
    public static function create(array $order, array $items): string
    {
        $pdo = Database::conn();
        $pdo->beginTransaction();
        try {
            $reference = 'XC-' . strtoupper(bin2hex(random_bytes(3))) . '-' . date('ymd');

            $orderId = Database::insert(
                'INSERT INTO orders
                 (reference,user_id,customer_name,email,phone,address,city,postal_code,country,notes,
                  subtotal,shipping,tax,total,payment_method,status)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $reference, $order['user_id'] ?: null, $order['customer_name'],
                    $order['email'], $order['phone'] ?? null, $order['address'],
                    $order['city'], $order['postal_code'] ?? null, $order['country'],
                    $order['notes'] ?? null, $order['subtotal'], $order['shipping'],
                    $order['tax'], $order['total'], $order['payment_method'] ?? 'cod', 'pending',
                ]
            );

            foreach ($items as $it) {
                Database::run(
                    'INSERT INTO order_items
                     (order_id,product_id,product_name,image,size,color,price,qty,line_total)
                     VALUES (?,?,?,?,?,?,?,?,?)',
                    [
                        $orderId, $it['product_id'] ?: null, $it['name'], $it['image'] ?? null,
                        $it['size'] ?? null, $it['color'] ?? null, $it['price'],
                        $it['qty'], $it['price'] * $it['qty'],
                    ]
                );
                // decrement stock
                Database::run(
                    'UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?',
                    [$it['qty'], $it['product_id']]
                );
            }

            $pdo->commit();
            return $reference;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findByReference(string $ref): ?array
    {
        return Database::first('SELECT * FROM orders WHERE reference = ?', [$ref]);
    }

    public static function find(int $id): ?array
    {
        return Database::first('SELECT * FROM orders WHERE id = ?', [$id]);
    }

    public static function items(int $orderId): array
    {
        return Database::all('SELECT * FROM order_items WHERE order_id = ?', [$orderId]);
    }

    public static function forUser(int $userId): array
    {
        return Database::all(
            'SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );
    }

    public static function all(): array
    {
        return Database::all(
            'SELECT o.*, (SELECT COUNT(*) FROM order_items i WHERE i.order_id = o.id) AS item_count
             FROM orders o ORDER BY o.created_at DESC'
        );
    }

    public static function updateStatus(int $id, string $status): void
    {
        $valid = ['pending','processing','shipped','delivered','cancelled'];
        if (!in_array($status, $valid, true)) return;
        Database::run('UPDATE orders SET status = ? WHERE id = ?', [$status, $id]);
    }

    public static function stats(): array
    {
        $row = Database::first(
            'SELECT
                COUNT(*) AS orders,
                COALESCE(SUM(total),0) AS revenue,
                COALESCE(SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END),0) AS pending
             FROM orders'
        );
        return $row ?: ['orders' => 0, 'revenue' => 0, 'pending' => 0];
    }
}
