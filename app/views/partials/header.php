<?php $categories = Category::all(); ?>
<div class="announce" data-reveal>
    <?= icon('sparkle', 18, 'announce__icon') ?>
    <span><?= e(Setting::get('announcement', 'Complimentary express shipping on orders over $150')) ?></span>
</div>

<header class="site-header" id="siteHeader">
    <div class="container site-header__inner">
        <button class="nav-toggle" id="navToggle" aria-label="Open menu">
            <?= icon('menu', 28) ?>
        </button>

        <a href="<?= base_url('/') ?>" class="brand">
            <span class="brand__name">Xclusive</span>
            <span class="brand__sub">Couture</span>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?= base_url('/') ?>" class="main-nav__link">Home</a>
            <a href="<?= base_url('shop') ?>" class="main-nav__link">Shop All</a>
            <div class="main-nav__dropdown">
                <span class="main-nav__link">Collections <?= icon('chevron-down', 16) ?></span>
                <div class="dropdown-panel">
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= base_url('collection/' . e($cat['slug'])) ?>" class="dropdown-panel__item">
                            <?= icon($cat['icon'] ?: 'tag', 36) ?>
                            <span><?= e($cat['name']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?= base_url('page/about') ?>" class="main-nav__link">About</a>
            <a href="<?= base_url('page/contact') ?>" class="main-nav__link">Contact</a>
        </nav>

        <div class="header-actions">
            <button class="icon-btn" id="searchToggle" aria-label="Search">
                <?= icon('search', 26) ?>
            </button>
            <a href="<?= base_url(auth_user() ? 'account' : 'login') ?>" class="icon-btn" aria-label="Account">
                <?= icon('user', 26) ?>
            </a>
            <button class="icon-btn cart-btn" id="cartToggle" aria-label="Cart">
                <?= icon('shopping-bag', 26) ?>
                <span class="cart-count" id="cartCount"><?= cart_count() ?></span>
            </button>
        </div>
    </div>

    <div class="search-bar" id="searchBar">
        <form action="<?= base_url('search') ?>" method="get" class="container search-bar__form">
            <?= icon('search', 24) ?>
            <input type="text" name="q" placeholder="Search for gowns, coats, accessories..." autocomplete="off">
            <button type="submit" class="btn btn--dark">Search</button>
        </form>
    </div>
</header>

<?php if ($msg = flash('success')): ?>
    <div class="toast toast--success" data-toast><?= icon('check', 20) ?><span><?= e($msg) ?></span></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="toast toast--error" data-toast><?= icon('warning', 20) ?><span><?= e($msg) ?></span></div>
<?php endif; ?>
