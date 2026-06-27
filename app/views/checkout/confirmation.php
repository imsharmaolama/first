<?php /** @var array $order @var array $items */ ?>
<section class="section">
    <div class="container" style="max-width:760px">
        <div style="text-align:center" data-reveal>
            <?= icon('check', 110) ?>
            <h1 style="font-size:2.6rem;margin:1rem 0 .3rem">Thank you!</h1>
            <p style="color:var(--ink-soft)">Your order has been received and is being prepared with care.</p>
            <p style="font-family:var(--serif);font-size:1.4rem;margin-top:1rem">Reference: <strong><?= e($order['reference']) ?></strong></p>
        </div>

        <div class="summary-card" style="position:static;margin-top:2.5rem" data-reveal data-delay="1">
            <h3 style="font-size:1.4rem">Order Details</h3>
            <div style="margin:1rem 0">
                <?php foreach ($items as $it): ?>
                    <div class="cart-line">
                        <img src="<?= e($it['image']) ?>" alt="<?= e($it['product_name']) ?>" class="cart-line__img">
                        <div class="cart-line__info">
                            <span class="cart-line__name" style="font-size:1rem"><?= e($it['product_name']) ?></span>
                            <p class="cart-line__meta">Qty <?= (int)$it['qty'] ?>
                                <?php if ($it['size']): ?> &middot; <?= e($it['size']) ?><?php endif; ?>
                                <?php if ($it['color']): ?> &middot; <?= e($it['color']) ?><?php endif; ?>
                            </p>
                            <span class="cart-line__price"><?= money($it['line_total']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-row"><span>Subtotal</span><span><?= money($order['subtotal']) ?></span></div>
            <div class="summary-row"><span>Shipping</span><span><?= $order['shipping'] > 0 ? money($order['shipping']) : 'Free' ?></span></div>
            <?php if ($order['tax'] > 0): ?><div class="summary-row"><span>Tax</span><span><?= money($order['tax']) ?></span></div><?php endif; ?>
            <div class="summary-row summary-row--total"><span>Total</span><strong><?= money($order['total']) ?></strong></div>

            <div class="pd-meta" style="margin-top:1.5rem">
                <span><?= icon('truck', 26) ?> Shipping to: <?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['country']) ?></span>
                <span><?= icon('mail', 26) ?> Confirmation sent to: <?= e($order['email']) ?></span>
                <span><?= icon('receipt', 26) ?> Status: <?= ucfirst(e($order['status'])) ?></span>
            </div>
        </div>

        <div style="text-align:center;margin-top:2rem" data-reveal>
            <a href="<?= base_url('shop') ?>" class="btn btn--dark">Continue Shopping</a>
            <?php if (auth_user()): ?><a href="<?= base_url('account/orders') ?>" class="btn btn--outline">View My Orders</a><?php endif; ?>
        </div>
    </div>
</section>
