<?php
/** @var array $p  product row. Optional: $delay */
$onSale = !empty($p['compare_price']) && $p['compare_price'] > $p['price'];
$full = floor($p['rating'] ?? 5);
?>
<article class="product-card" data-reveal data-delay="<?= (int)($delay ?? 0) ?>">
    <div class="product-card__media">
        <div class="product-card__badges">
            <?php if (!empty($p['is_new'])): ?><span class="badge badge--new">New</span><?php endif; ?>
            <?php if ($onSale): ?><span class="badge badge--sale">Sale</span><?php endif; ?>
        </div>
        <button class="icon-btn product-card__fav" aria-label="Add to wishlist"><?= icon('heart', 24) ?></button>
        <a href="<?= base_url('product/' . e($p['slug'])) ?>">
            <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" decoding="async">
        </a>
        <form action="<?= base_url('cart/add') ?>" method="post" class="product-card__quick">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
            <input type="hidden" name="qty" value="1">
            <button type="submit" class="btn btn--dark btn--block btn--sm"><?= icon('shopping-bag', 20) ?> Add to Bag</button>
        </form>
    </div>
    <?php if (!empty($p['category_name'])): ?>
        <span class="product-card__cat"><?= e($p['category_name']) ?></span>
    <?php endif; ?>
    <h3 class="product-card__name"><a href="<?= base_url('product/' . e($p['slug'])) ?>"><?= e($p['name']) ?></a></h3>
    <div class="stars" aria-label="Rated <?= e((string)($p['rating'] ?? 5)) ?> of 5">
        <?php for ($i = 0; $i < 5; $i++): ?><?= $i < $full ? '&#9733;' : '&#9734;' ?><?php endfor; ?>
    </div>
    <div class="product-card__price">
        <span class="price-now"><?= money($p['price']) ?></span>
        <?php if ($onSale): ?><span class="price-was"><?= money($p['compare_price']) ?></span><?php endif; ?>
    </div>
</article>
