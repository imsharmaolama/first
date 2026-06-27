<?php
/** @var array $product @var array $gallery @var array $sizes @var array $colors @var array $related */
$onSale = !empty($product['compare_price']) && $product['compare_price'] > $product['price'];
$lowStock = $product['stock'] > 0 && $product['stock'] <= 5;
$full = floor($product['rating'] ?? 5);
?>

<div class="page-banner" style="padding:2rem 0">
    <div class="container">
        <p class="page-banner__crumbs">
            <a href="<?= base_url('/') ?>">Home</a> /
            <a href="<?= base_url('shop') ?>">Shop</a>
            <?php if (!empty($product['category_slug'])): ?>
                / <a href="<?= base_url('collection/' . e($product['category_slug'])) ?>"><?= e($product['category_name']) ?></a>
            <?php endif; ?>
            / <?= e($product['name']) ?>
        </p>
    </div>
</div>

<section class="section section--tight">
    <div class="container pd">
        <!-- Gallery -->
        <div class="pd-gallery" data-reveal>
            <div class="pd-gallery__main">
                <img id="pdMainImg" src="<?= e($gallery[0] ?? $product['image']) ?>" alt="<?= e($product['name']) ?>">
            </div>
            <?php if (count($gallery) > 1): ?>
                <div class="pd-thumbs">
                    <?php foreach ($gallery as $i => $img): ?>
                        <div class="pd-thumb <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= e($img) ?>" alt="View <?= $i + 1 ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="pd-info" data-reveal data-delay="1">
            <span class="pd-info__cat"><?= e($product['category_name'] ?? 'Couture') ?></span>
            <h1 class="pd-info__title"><?= e($product['name']) ?></h1>
            <div class="stars" aria-label="Rated <?= e((string)$product['rating']) ?> of 5">
                <?php for ($i = 0; $i < 5; $i++): ?><?= $i < $full ? '&#9733;' : '&#9734;' ?><?php endfor; ?>
                <span style="color:var(--ink-soft);margin-left:.5rem;font-size:.85rem"><?= e((string)$product['rating']) ?> / 5</span>
            </div>

            <div class="pd-price">
                <span class="price-now"><?= money($product['price']) ?></span>
                <?php if ($onSale): ?><span class="price-was"><?= money($product['compare_price']) ?></span><?php endif; ?>
            </div>

            <p style="color:var(--ink-soft)"><?= e($product['short_desc']) ?></p>

            <form action="<?= base_url('cart/add') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <?php if ($sizes): ?>
                    <div class="pd-section" style="border:none;padding:0;margin-top:1.4rem">
                        <p class="opt-label">Size</p>
                        <input type="hidden" name="size" value="<?= e($sizes[0]) ?>">
                        <div class="opt-row" data-opt-group="size">
                            <?php foreach ($sizes as $i => $s): ?>
                                <span class="opt-chip <?= $i === 0 ? 'selected' : '' ?>" data-value="<?= e($s) ?>"><?= e($s) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($colors): ?>
                    <div>
                        <p class="opt-label">Colour</p>
                        <input type="hidden" name="color" value="<?= e($colors[0]) ?>">
                        <div class="opt-row" data-opt-group="color">
                            <?php foreach ($colors as $i => $c): ?>
                                <span class="opt-chip <?= $i === 0 ? 'selected' : '' ?>" data-value="<?= e($c) ?>"><?= e($c) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="pd-qty">
                    <div class="qty-stepper">
                        <button type="button" data-step="down">&minus;</button>
                        <input type="number" name="qty" value="1" min="1" readonly>
                        <button type="button" data-step="up">+</button>
                    </div>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="stock-pill <?= $lowStock ? 'stock-pill--low' : '' ?>">
                            <?= icon('check', 20) ?>
                            <?= $lowStock ? 'Only ' . (int)$product['stock'] . ' left' : 'In stock' ?>
                        </span>
                    <?php else: ?>
                        <span class="stock-pill stock-pill--low"><?= icon('warning', 20) ?> Sold out</span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn--dark btn--block" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                    <?= icon('shopping-bag', 22) ?> Add to Bag
                </button>
            </form>

            <div class="pd-meta">
                <span><?= icon('truck', 26) ?> Free express shipping over <?= money(FREE_SHIPPING_THRESHOLD) ?></span>
                <span><?= icon('refresh', 26) ?> 30-day easy returns</span>
                <span><?= icon('shield', 26) ?> Secure, encrypted checkout</span>
                <?php if (!empty($product['sku'])): ?><span><?= icon('tag', 26) ?> SKU: <?= e($product['sku']) ?></span><?php endif; ?>
            </div>

            <?php if (!empty($product['description'])): ?>
                <div class="pd-section">
                    <h3 style="font-size:1.4rem">Details</h3>
                    <p style="color:var(--ink-soft)"><?= nl2br(e($product['description'])) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="section section--tight" style="background:var(--bg-2)">
    <div class="container">
        <div class="section-head" data-reveal>
            <p class="section-head__eyebrow">You may also love</p>
            <h2 class="section-head__title">Complete the Look</h2>
        </div>
        <div class="product-grid">
            <?php foreach ($related as $i => $p): ?>
                <?php $delay = $i % 4 + 1; require dirname(__DIR__) . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
