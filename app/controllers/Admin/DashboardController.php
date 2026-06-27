<?php
namespace Admin;

use Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();

        $stats = \Order::stats();
        $this->adminView('admin/dashboard', [
            'pageTitle'     => 'Dashboard',
            'active'        => 'dashboard',
            'stats'         => $stats,
            'productCount'  => count(\Product::allAdmin()),
            'customerCount' => count(\User::all()),
            'recentOrders'  => array_slice(\Order::all(), 0, 6),
            'lowStock'      => \Database::all('SELECT name, stock FROM products WHERE is_active = 1 ORDER BY stock ASC LIMIT 5'),
        ]);
    }
}
