<?php
namespace Admin;

use Controller;

class CategoriesController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/categories/index', [
            'pageTitle'  => 'Categories',
            'active'     => 'categories',
            'categories' => \Category::withCounts(),
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/categories'); }

        $name = \trim($_POST['name'] ?? '');
        if ($name === '') {
            \flash('error', 'Category name is required.');
            \redirect('admin/categories');
        }
        $slug = \trim($_POST['slug'] ?? '');
        \Category::create([
            'name'        => $name,
            'slug'        => $slug !== '' ? $slug : \slugify($name),
            'description' => \trim($_POST['description'] ?? ''),
            'image'       => \trim($_POST['image'] ?? ''),
            'icon'        => \trim($_POST['icon'] ?? 'tag'),
            'position'    => (int) ($_POST['position'] ?? 0),
        ]);
        \flash('success', 'Category added.');
        \redirect('admin/categories');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/categories'); }
        \Category::delete((int) $id);
        \flash('success', 'Category deleted.');
        \redirect('admin/categories');
    }
}
