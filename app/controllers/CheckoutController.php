<?php
class CheckoutController extends Controller
{
    public function index(): void
    {
        if (Cart::isEmpty()) {
            flash('error', 'Your bag is empty.');
            redirect('shop');
        }
        $this->view('checkout/index', [
            'pageTitle' => 'Checkout',
            'user'      => auth_user(),
        ]);
    }

    public function place(): void
    {
        if (!csrf_verify()) { redirect('checkout'); }
        if (Cart::isEmpty()) { redirect('shop'); }

        $required = ['customer_name', 'email', 'address', 'city', 'country'];
        foreach ($required as $field) {
            if (empty(trim($_POST[$field] ?? ''))) {
                flash('error', 'Please complete all required fields.');
                redirect('checkout');
            }
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        if (!$email) {
            flash('error', 'Please enter a valid email address.');
            redirect('checkout');
        }

        $items = [];
        foreach (Cart::items() as $line) {
            $items[] = [
                'product_id' => $line['product_id'],
                'name'       => $line['name'],
                'image'      => $line['image'],
                'size'       => $line['size'],
                'color'      => $line['color'],
                'price'      => $line['price'],
                'qty'        => $line['qty'],
            ];
        }

        $order = [
            'user_id'        => auth_user()['id'] ?? null,
            'customer_name'  => trim($_POST['customer_name']),
            'email'          => $email,
            'phone'          => trim($_POST['phone'] ?? ''),
            'address'        => trim($_POST['address']),
            'city'           => trim($_POST['city']),
            'postal_code'    => trim($_POST['postal_code'] ?? ''),
            'country'        => trim($_POST['country']),
            'notes'          => trim($_POST['notes'] ?? ''),
            'subtotal'       => Cart::subtotal(),
            'shipping'       => Cart::shipping(),
            'tax'            => Cart::tax(),
            'total'          => Cart::total(),
            'payment_method' => in_array($_POST['payment_method'] ?? 'cod', ['cod', 'card'], true) ? $_POST['payment_method'] : 'cod',
        ];

        try {
            $reference = Order::create($order, $items);
            Cart::clear();
            flash('success', 'Order placed! Your reference is ' . $reference . '.');
            redirect('order/' . $reference);
        } catch (Throwable $e) {
            flash('error', APP_DEBUG ? $e->getMessage() : 'We could not process your order. Please try again.');
            redirect('checkout');
        }
    }

    public function confirmation(string $ref): void
    {
        $order = Order::findByReference($ref);
        if (!$order) { (new PageController())->notFound(); return; }

        $this->view('checkout/confirmation', [
            'pageTitle' => 'Order Confirmed',
            'order'     => $order,
            'items'     => Order::items((int) $order['id']),
        ]);
    }
}
