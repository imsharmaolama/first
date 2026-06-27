<?php /** @var array $products @var array $categories @var ?int $activeCatId @var string $sort */ ?>

<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / Shop</p>
        <h1 class="page-banner__title"><?= e($heading) ?></h1>
        <p class="section-head__text" style="margin-top:.5rem"><?= e($subheading) ?></p>
    </div>
</div>

<section class="section section--tight">
    <div class="container shop-layout">
        <aside class="shop-filters" data-reveal>
            <div class="filter-group">
                <h4 class="filter-group__title"><?= icon('sliders', 24) ?> Collections</h4>
                <a href="<?= base_url('shop') ?>" class="filter-link <?= $activeCatId ? '' : 'active' ?>">
                    <span>All Pieces</span>
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('collection/' . e($cat['slug'])) ?>"
                       class="filter-link <?= $activeCatId === (int)$cat['id'] ? 'active' : '' ?>">
                        <span><?= e($cat['name']) ?></span>
                        <span><?= (int) $cat['product_count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="filter-group">
                <h4 class="filter-group__title"><?= icon('truck', 24) ?> Need help?</h4>
                <a href="<?= base_url('page/contact') ?>" class="filter-link"><span>Contact a stylist</span></a>
                <a href="<?= base_url('page/shipping') ?>" class="filter-link"><span>Shipping &amp; returns</span></a>
            </div>
        </aside>

        <div>
            <div class="shop-toolbar" data-reveal>
                <span class="shop-toolbar__count"><?= count($products) ?> piece(s)</span>
                <form method="get" id="sortForm">
                    <?php if (!empty($q)): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                    <?php if ($activeCatId && empty($q)): ?><input type="hidden" name="category" value="<?= (int)$activeCatId ?>"><?php endif; ?>
                    <select name="sort" class="select-pill" onchange="document.getElementById('sortForm').submit()">
                        <option value="newest"     <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
                        <option value="price_asc"  <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="rating"     <?= $sort === 'rating' ? 'selected' : '' ?>>Top Rated</option>
                        <option value="name"       <?= $sort === 'name' ? 'selected' : '' ?>>Alphabetical</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <?= icon('search', 90) ?>
                    <p>No pieces found. Try another collection or search term.</p>
                    <a href="<?= base_url('shop') ?>" class="btn btn--dark">Browse all</a>
                </div>
            <?php else: ?>
                <div class="product-grid product-grid--3">
                    <?php foreach ($products as $i => $p): ?>
                        <?php $delay = $i % 3 + 1; require dirname(__DIR__) . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
