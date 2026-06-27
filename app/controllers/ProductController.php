<?php
class ProductController extends Controller
{
    public function show(string $slug): void
    {
        $product = Product::findBySlug($slug);
        if (!$product) { (new PageController())->notFound(); return; }

        $this->view('product/show', [
            'pageTitle' => $product['name'],
            'product'   => $product,
            'gallery'   => Product::gallery($product),
            'sizes'     => Product::list($product['sizes']),
            'colors'    => Product::list($product['colors']),
            'related'   => Product::related($product, 4),
        ]);
    }
}
