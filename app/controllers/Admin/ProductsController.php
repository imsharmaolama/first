<?php
namespace Admin;

use Controller;

class ProductsController extends Controller
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/products/index', [
            'pageTitle' => 'Products',
            'active'    => 'products',
            'products'  => \Product::allAdmin(),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->adminView('admin/products/form', [
            'pageTitle'  => 'Add Product',
            'active'     => 'products',
            'product'    => null,
            'categories' => \Category::all(),
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/products'); }

        $data = $this->collect();
        if ($data['name'] === '') {
            \flash('error', 'Product name is required.');
            \redirect('admin/products/create');
        }
        \Product::create($data);
        \flash('success', 'Product created.');
        \redirect('admin/products');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $product = \Product::find((int) $id);
        if (!$product) { \redirect('admin/products'); }
        $this->adminView('admin/products/form', [
            'pageTitle'  => 'Edit Product',
            'active'     => 'products',
            'product'    => $product,
            'categories' => \Category::all(),
        ]);
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/products'); }

        $product = \Product::find((int) $id);
        if (!$product) { \redirect('admin/products'); }

        \Product::update((int) $id, $this->collect());
        \flash('success', 'Product updated.');
        \redirect('admin/products');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        if (!\csrf_verify()) { \redirect('admin/products'); }
        \Product::delete((int) $id);
        \flash('success', 'Product deleted.');
        \redirect('admin/products');
    }

    /** Collect & normalise form input. */
    private function collect(): array
    {
        $name = \trim($_POST['name'] ?? '');
        $slug = \trim($_POST['slug'] ?? '');
        if ($slug === '' && $name !== '') { $slug = \slugify($name); }

        return [
            'category_id'   => $_POST['category_id'] ?? null,
            'name'          => $name,
            'slug'          => $slug,
            'sku'           => \trim($_POST['sku'] ?? ''),
            'short_desc'    => \trim($_POST['short_desc'] ?? ''),
            'description'   => \trim($_POST['description'] ?? ''),
            'price'         => (float) ($_POST['price'] ?? 0),
            'compare_price' => $_POST['compare_price'] !== '' ? (float) $_POST['compare_price'] : null,
            'stock'         => (int) ($_POST['stock'] ?? 0),
            'image'         => \trim($_POST['image'] ?? ''),
            'gallery'       => \trim($_POST['gallery'] ?? ''),
            'sizes'         => \trim($_POST['sizes'] ?? ''),
            'colors'        => \trim($_POST['colors'] ?? ''),
            'is_featured'   => isset($_POST['is_featured']),
            'is_new'        => isset($_POST['is_new']),
            'is_active'     => isset($_POST['is_active']),
        ];
    }
}
