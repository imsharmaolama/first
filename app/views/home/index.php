<?php /** @var array $categories @var array $featured @var array $newest */ ?>

<!-- Hero -->
<section class="hero">
    <div class="hero__bg">
        <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1800&q=80" alt="Couture editorial">
    </div>
    <div class="container">
        <div class="hero__content" data-reveal>
            <p class="hero__eyebrow">The New Collection</p>
            <h1 class="hero__title"><?= e(Setting::get('hero_title', 'Timeless Couture, Redefined')) ?></h1>
            <p class="hero__text"><?= e(Setting::get('hero_subtitle', 'Discover hand-crafted pieces designed to move with you.')) ?></p>
            <div class="hero__cta">
                <a href="<?= base_url('shop') ?>" class="btn btn--light">Shop the Collection</a>
                <a href="<?= base_url('collection/dresses') ?>" class="btn btn--outline" style="color:#fff;border-color:rgba(255,255,255,.6)">Explore Gowns</a>
            </div>
        </div>
    </div>
</section>

<!-- Marquee -->
<div class="marquee">
    <div class="marquee__track">
        <?php for ($i = 0; $i < 2; $i++): ?>
            <span class="marquee__item"><?= icon('sparkle', 26) ?> Hand-finished</span>
            <span class="marquee__item"><?= icon('leaf', 26) ?> Ethically made</span>
            <span class="marquee__item"><?= icon('truck', 26) ?> Free express shipping</span>
            <span class="marquee__item"><?= icon('refresh', 26) ?> 30-day returns</span>
            <span class="marquee__item"><?= icon('shield', 26) ?> Secure checkout</span>
        <?php endfor; ?>
    </div>
</div>

<!-- Collections -->
<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="section-head__eyebrow">Curated Collections</p>
            <h2 class="section-head__title">Shop by Category</h2>
            <p class="section-head__text">From statement gowns to everyday essentials, explore pieces crafted with intention.</p>
        </div>
        <div class="cat-grid">
            <?php foreach (array_slice($categories, 0, 6) as $i => $cat): ?>
                <a href="<?= base_url('collection/' . e($cat['slug'])) ?>" class="cat-card" data-reveal data-delay="<?= $i % 3 + 1 ?>">
                    <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy" decoding="async">
                    <div class="cat-card__overlay">
                        <span class="cat-card__icon"><?= icon($cat['icon'] ?: 'tag', 56) ?></span>
                        <span class="cat-card__name"><?= e($cat['name']) ?></span>
                        <span class="cat-card__count"><?= (int) $cat['product_count'] ?> pieces</span>
                        <span class="cat-card__go">Discover <?= icon('arrow-right', 18) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured products -->
<section class="section section--tight" style="background:var(--bg-2)">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="section-head__eyebrow">Most Coveted</p>
            <h2 class="section-head__title">Featured Pieces</h2>
        </div>
        <div class="product-grid">
            <?php foreach ($featured as $i => $p): ?>
                <?php $delay = $i % 4 + 1; require dirname(__DIR__) . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:3rem" data-reveal>
            <a href="<?= base_url('shop') ?>" class="btn btn--dark">View All Pieces</a>
        </div>
    </div>
</section>

<!-- Split feature -->
<section class="section">
    <div class="container split">
        <div class="split__media" data-reveal>
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1100&q=80" alt="The atelier">
        </div>
        <div data-reveal data-delay="1">
            <p class="section-head__eyebrow">The Atelier</p>
            <h2 class="split__title">Crafted by hand, made to last</h2>
            <p style="color:var(--ink-soft);margin:1.2rem 0 2rem">Every Xclusive Couture piece is cut, sewn and finished by master artisans using responsibly sourced fabrics. We design in limited runs so each piece feels personal - never mass produced.</p>
            <a href="<?= base_url('page/about') ?>" class="btn btn--outline">Our Story</a>
        </div>
    </div>
</section>

<!-- New arrivals -->
<section class="section section--tight">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="section-head__eyebrow">Just In</p>
            <h2 class="section-head__title">New Arrivals</h2>
        </div>
        <div class="product-grid">
            <?php foreach ($newest as $i => $p): ?>
                <?php $delay = $i % 4 + 1; require dirname(__DIR__) . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Value props -->
<section class="section section--tight" style="background:var(--bg-2)">
    <div class="container values">
        <?php
        $vals = [
            ['truck',  'Complimentary Shipping', 'Free express delivery on orders over ' . money(FREE_SHIPPING_THRESHOLD) . '.'],
            ['refresh','Effortless Returns',     '30-day easy returns on all full-price pieces.'],
            ['shield', 'Secure Checkout',        'Your payment details are always protected.'],
            ['gift',   'Gift Wrapping',          'Add elegant gift packaging at checkout.'],
        ];
        foreach ($vals as $i => $v): ?>
            <div class="value-card" data-reveal data-delay="<?= $i + 1 ?>">
                <?= icon($v[0], 64) ?>
                <h4><?= e($v[1]) ?></h4>
                <p><?= e($v[2]) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
