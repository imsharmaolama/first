<?php
namespace Admin;

use Controller;

class OrdersController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/orders/index', [
            'pageTitle' => 'Orders',
            'active'    => 'orders',
            'orders'    => \Order::all(),
        ]);
    }

    public function view(string $id): void
    {
        $this->requireAdmin();
        $order = \Order::find((int) $id);
        if (!$order) { \redirect('admin/orders'); }
        $this->adminView('admin/orders/view', [
            'pageTitle' => 'Order ' . $order['reference'],
            'active'    => 'orders',
            'order'     => $order,
            'items'     => \Order::items((int) $order['id']),
        ]);
    }

    public function updateStatus(string $id): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/orders'); }
        \Order::updateStatus((int) $id, $_POST['status'] ?? '');
        \flash('success', 'Order status updated.');
        \redirect('admin/orders/view/' . (int) $id);
    }
}
