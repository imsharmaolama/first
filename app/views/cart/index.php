<?php $items = Cart::items(); ?>
<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / Shopping Bag</p>
        <h1 class="page-banner__title">Your Bag</h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container">
        <?php if (Cart::isEmpty()): ?>
            <div class="empty-state" data-reveal>
                <?= icon('shopping-bag', 110) ?>
                <h2 style="font-size:2rem;margin:0">Your bag is empty</h2>
                <p>Discover something beautiful to fill it.</p>
                <a href="<?= base_url('shop') ?>" class="btn btn--dark">Shop the Collection</a>
            </div>
        <?php else: ?>
            <div class="cart-page">
                <div data-reveal>
                    <table class="cart-table">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Quantity</th><th style="text-align:right">Total</th><th></th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $key => $line): ?>
                            <tr>
                                <td>
                                    <div class="cart-prod">
                                        <img src="<?= e($line['image']) ?>" alt="<?= e($line['name']) ?>">
                                        <div>
                                            <a href="<?= base_url('product/' . e($line['slug'])) ?>" style="font-family:var(--serif);font-size:1.2rem"><?= e($line['name']) ?></a>
                                            <p style="color:var(--ink-soft);font-size:.85rem;margin:.3rem 0 0">
                                                <?php if ($line['size']): ?>Size: <?= e($line['size']) ?><?php endif; ?>
                                                <?php if ($line['color']): ?> &middot; <?= e($line['color']) ?><?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td><?= money($line['price']) ?></td>
                                <td>
                                    <form action="<?= base_url('cart/update') ?>" method="post" class="qty-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="key" value="<?= e($key) ?>">
                                        <button type="submit" name="qty" value="<?= $line['qty'] - 1 ?>" class="qty-btn" aria-label="Decrease">-</button>
                                        <span class="qty-val"><?= (int) $line['qty'] ?></span>
                                        <button type="submit" name="qty" value="<?= $line['qty'] + 1 ?>" class="qty-btn" aria-label="Increase">+</button>
                                    </form>
                                </td>
                                <td style="text-align:right;font-weight:500"><?= money($line['price'] * $line['qty']) ?></td>
                                <td style="text-align:right">
                                    <form action="<?= base_url('cart/remove') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="key" value="<?= e($key) ?>">
                                        <button type="submit" class="icon-btn" aria-label="Remove item"><?= icon('trash', 24) ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="<?= base_url('shop') ?>" class="btn btn--outline btn--sm" style="margin-top:1.5rem"><?= icon('arrow-right', 18) ?> Continue Shopping</a>
                </div>

                <aside class="summary-card" data-reveal data-delay="1">
                    <h3 style="font-size:1.5rem">Order Summary</h3>
                    <div class="summary-row"><span>Subtotal</span><span><?= money(Cart::subtotal()) ?></span></div>
                    <div class="summary-row"><span>Shipping</span><span><?= Cart::shipping() > 0 ? money(Cart::shipping()) : 'Free' ?></span></div>
                    <?php if (TAX_RATE > 0): ?>
                        <div class="summary-row"><span>Tax</span><span><?= money(Cart::tax()) ?></span></div>
                    <?php endif; ?>
                    <div class="summary-row summary-row--total"><span>Total</span><strong><?= money(Cart::total()) ?></strong></div>
                    <a href="<?= base_url('checkout') ?>" class="btn btn--dark btn--block" style="margin-top:1.2rem"><?= icon('lock', 20) ?> Secure Checkout</a>
                    <p class="ship-hint" style="justify-content:center;margin-top:1rem"><?= icon('shield', 20) ?> Encrypted &amp; secure</p>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
