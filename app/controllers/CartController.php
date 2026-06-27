<?php
class CartController extends Controller
{
    public function index(): void
    {
        $this->view('cart/index', ['pageTitle' => 'Shopping Bag']);
    }

    public function add(): void
    {
        if (!csrf_verify()) { redirect('/'); }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty       = max(1, (int) ($_POST['qty'] ?? 1));
        $size      = $_POST['size'] ?? null;
        $color     = $_POST['color'] ?? null;

        if (Cart::add($productId, $qty, $size ?: null, $color ?: null)) {
            flash('success', 'Added to your bag.');
        } else {
            flash('error', 'Sorry, that piece is unavailable.');
        }
        redirect($_SERVER['HTTP_REFERER'] ?? 'cart');
    }

    public function update(): void
    {
        if (!csrf_verify()) { redirect('cart'); }
        Cart::update((string) ($_POST['key'] ?? ''), (int) ($_POST['qty'] ?? 0));
        redirect($_SERVER['HTTP_REFERER'] ?? 'cart');
    }

    public function remove(): void
    {
        if (!csrf_verify()) { redirect('cart'); }
        Cart::remove((string) ($_POST['key'] ?? ''));
        flash('success', 'Item removed.');
        redirect($_SERVER['HTTP_REFERER'] ?? 'cart');
    }
}
