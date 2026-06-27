<?php
/**
 * Cart - session-based shopping cart.
 * Lines are keyed by product+size+color so variants are separate lines.
 */
class Cart
{
    private static function &store(): array
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    private static function key(int $productId, ?string $size, ?string $color): string
    {
        return $productId . '|' . ($size ?? '') . '|' . ($color ?? '');
    }

    public static function add(int $productId, int $qty = 1, ?string $size = null, ?string $color = null): bool
    {
        $product = Product::find($productId);
        if (!$product || !$product['is_active']) {
            return false;
        }

        $cart = &self::store();
        $key  = self::key($productId, $size, $color);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += max(1, $qty);
        } else {
            $cart[$key] = [
                'product_id' => (int) $product['id'],
                'name'       => $product['name'],
                'slug'       => $product['slug'],
                'image'      => $product['image'],
                'price'      => (float) $product['price'],
                'size'       => $size,
                'color'      => $color,
                'qty'        => max(1, $qty),
            ];
        }
        return true;
    }

    public static function update(string $key, int $qty): void
    {
        $cart = &self::store();
        if (!isset($cart[$key])) return;
        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = $qty;
        }
    }

    public static function remove(string $key): void
    {
        $cart = &self::store();
        unset($cart[$key]);
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function items(): array
    {
        return self::store();
    }

    public static function subtotal(): float
    {
        $total = 0;
        foreach (self::store() as $line) {
            $total += $line['price'] * $line['qty'];
        }
        return $total;
    }

    public static function shipping(): float
    {
        $sub = self::subtotal();
        if ($sub <= 0 || $sub >= FREE_SHIPPING_THRESHOLD) {
            return 0.0;
        }
        return FLAT_SHIPPING_RATE;
    }

    public static function tax(): float
    {
        return round(self::subtotal() * TAX_RATE, 2);
    }

    public static function total(): float
    {
        return self::subtotal() + self::shipping() + self::tax();
    }

    public static function isEmpty(): bool
    {
        return count(self::store()) === 0;
    }
}
