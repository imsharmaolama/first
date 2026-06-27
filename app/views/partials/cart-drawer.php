<?php $items = Cart::items(); ?>
<div class="drawer-overlay" id="drawerOverlay"></div>
<aside class="cart-drawer" id="cartDrawer" aria-label="Shopping bag">
    <div class="cart-drawer__head">
        <h3><?= icon('shopping-bag', 30) ?> Your Bag</h3>
        <button class="icon-btn" id="cartClose" aria-label="Close"><?= icon('close', 26) ?></button>
    </div>

    <div class="cart-drawer__body" id="cartDrawerBody">
        <?php if (Cart::isEmpty()): ?>
            <div class="cart-empty">
                <?= icon('shopping-bag', 90) ?>
                <p>Your bag is empty.</p>
                <a href="<?= base_url('shop') ?>" class="btn btn--dark">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach ($items as $key => $line): ?>
                <div class="cart-line">
                    <img src="<?= e($line['image']) ?>" alt="<?= e($line['name']) ?>" class="cart-line__img">
                    <div class="cart-line__info">
                        <a href="<?= base_url('product/' . e($line['slug'])) ?>" class="cart-line__name"><?= e($line['name']) ?></a>
                        <p class="cart-line__meta">
                            <?php if ($line['size']): ?>Size: <?= e($line['size']) ?><?php endif; ?>
                            <?php if ($line['color']): ?> &middot; <?= e($line['color']) ?><?php endif; ?>
                        </p>
                        <div class="cart-line__bottom">
                            <form action="<?= base_url('cart/update') ?>" method="post" class="qty-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="key" value="<?= e($key) ?>">
                                <button type="submit" name="qty" value="<?= $line['qty'] - 1 ?>" class="qty-btn">-</button>
                                <span class="qty-val"><?= (int) $line['qty'] ?></span>
                                <button type="submit" name="qty" value="<?= $line['qty'] + 1 ?>" class="qty-btn">+</button>
                            </form>
                            <span class="cart-line__price"><?= money($line['price'] * $line['qty']) ?></span>
                        </div>
                    </div>
                    <form action="<?= base_url('cart/remove') ?>" method="post" class="cart-line__remove">
                        <?= csrf_field() ?>
                        <input type="hidden" name="key" value="<?= e($key) ?>">
                        <button type="submit" class="icon-btn" aria-label="Remove"><?= icon('trash', 22) ?></button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if (!Cart::isEmpty()): ?>
        <div class="cart-drawer__foot">
            <?php if (Cart::subtotal() < FREE_SHIPPING_THRESHOLD): ?>
                <p class="ship-hint"><?= icon('truck', 22) ?> Add <?= money(FREE_SHIPPING_THRESHOLD - Cart::subtotal()) ?> more for free shipping</p>
            <?php else: ?>
                <p class="ship-hint ship-hint--ok"><?= icon('truck', 22) ?> You've unlocked free shipping!</p>
            <?php endif; ?>
            <div class="cart-drawer__total">
                <span>Subtotal</span>
                <strong><?= money(Cart::subtotal()) ?></strong>
            </div>
            <a href="<?= base_url('cart') ?>" class="btn btn--outline btn--block">View Bag</a>
            <a href="<?= base_url('checkout') ?>" class="btn btn--dark btn--block">Checkout</a>
        </div>
    <?php endif; ?>
</aside>
