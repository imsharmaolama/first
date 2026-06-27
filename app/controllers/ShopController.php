<?php
class ShopController extends Controller
{
    public function index(): void
    {
        $sort       = $_GET['sort'] ?? 'newest';
        $categoryId  = isset($_GET['category']) ? (int) $_GET['category'] : null;
        $activeCat   = $categoryId ? Category::find($categoryId) : null;

        $products = Product::query([
            'category_id' => $categoryId,
            'sort'        => $sort,
        ]);

        $this->view('shop/index', [
            'pageTitle'  => $activeCat ? $activeCat['name'] : 'Shop All',
            'heading'    => $activeCat ? $activeCat['name'] : 'Shop All',
            'subheading' => $activeCat['description'] ?? 'The complete Xclusive Couture collection.',
            'products'   => $products,
            'categories' => Category::withCounts(),
            'activeCatId'=> $categoryId,
            'sort'       => $sort,
            'q'          => null,
        ]);
    }

    public function collection(string $slug): void
    {
        $cat = Category::findBySlug($slug);
        if (!$cat) { (new PageController())->notFound(); return; }

        $sort = $_GET['sort'] ?? 'newest';
        $products = Product::query(['category_id' => (int) $cat['id'], 'sort' => $sort]);

        $this->view('shop/index', [
            'pageTitle'  => $cat['name'],
            'heading'    => $cat['name'],
            'subheading' => $cat['description'] ?: 'The complete Xclusive Couture collection.',
            'products'   => $products,
            'categories' => Category::withCounts(),
            'activeCatId'=> (int) $cat['id'],
            'sort'       => $sort,
            'q'          => null,
        ]);
    }

    public function search(): void
    {
        $q = trim($_GET['q'] ?? '');
        $sort = $_GET['sort'] ?? 'newest';
        $products = $q !== '' ? Product::query(['search' => $q, 'sort' => $sort]) : [];

        $this->view('shop/index', [
            'pageTitle'  => 'Search',
            'heading'    => $q !== '' ? 'Results for "' . $q . '"' : 'Search',
            'subheading' => count($products) . ' piece(s) found.',
            'products'   => $products,
            'categories' => Category::withCounts(),
            'activeCatId'=> null,
            'sort'       => $sort,
            'q'          => $q,
        ]);
    }
}
