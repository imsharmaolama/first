<?php
namespace Admin;

use Controller;

class CustomersController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/customers/index', [
            'pageTitle' => 'Customers',
            'active'    => 'customers',
            'customers' => \User::all(),
        ]);
    }
}
