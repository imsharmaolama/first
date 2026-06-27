<?php /** @var ?array $user */ $items = Cart::items(); ?>
<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('cart') ?>">Bag</a> / Checkout</p>
        <h1 class="page-banner__title">Checkout</h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container cart-page">
        <form action="<?= base_url('checkout') ?>" method="post" data-reveal>
            <?= csrf_field() ?>

            <h3 style="font-size:1.5rem;margin-bottom:1.2rem"><?= icon('user', 30) ?> Contact &amp; Shipping</h3>
            <div class="form-grid form-grid--2">
                <div class="field"><label>Full Name *</label><input type="text" name="customer_name" value="<?= e($user['name'] ?? '') ?>" required></div>
                <div class="field"><label>Email *</label><input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required></div>
                <div class="field"><label>Phone</label><input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>"></div>
                <div class="field"><label>Country *</label><input type="text" name="country" required></div>
                <div class="field" style="grid-column:1/-1"><label>Address *</label><input type="text" name="address" required></div>
                <div class="field"><label>City *</label><input type="text" name="city" required></div>
                <div class="field"><label>Postal Code</label><input type="text" name="postal_code"></div>
                <div class="field" style="grid-column:1/-1"><label>Order Notes</label><textarea name="notes" rows="3" placeholder="Delivery instructions, gift message..."></textarea></div>
            </div>

            <h3 style="font-size:1.5rem;margin:2rem 0 1.2rem"><?= icon('credit-card', 30) ?> Payment</h3>
            <div class="opt-row" data-pay>
                <label class="opt-chip selected" style="display:flex;align-items:center;gap:.5rem">
                    <input type="radio" name="payment_method" value="cod" checked hidden> Cash on Delivery
                </label>
                <label class="opt-chip" style="display:flex;align-items:center;gap:.5rem">
                    <input type="radio" name="payment_method" value="card" hidden> Card on Delivery
                </label>
            </div>
            <p style="color:var(--ink-soft);font-size:.85rem"><?= icon('shield', 20) ?> This demo store records the order; integrate a gateway (Stripe/PayPal) for live card payments.</p>

            <button type="submit" class="btn btn--dark btn--block" style="margin-top:1.5rem"><?= icon('check', 22) ?> Place Order</button>
        </form>

        <aside class="summary-card" data-reveal data-delay="1">
            <h3 style="font-size:1.5rem">Your Order</h3>
            <div style="max-height:320px;overflow:auto;margin:1rem 0">
                <?php foreach ($items as $line): ?>
                    <div class="cart-line" style="border-color:var(--line)">
                        <img src="<?= e($line['image']) ?>" alt="<?= e($line['name']) ?>" class="cart-line__img">
                        <div class="cart-line__info">
                            <span class="cart-line__name" style="font-size:1rem"><?= e($line['name']) ?></span>
                            <p class="cart-line__meta">Qty <?= (int)$line['qty'] ?><?php if ($line['size']): ?> &middot; <?= e($line['size']) ?><?php endif; ?></p>
                            <span class="cart-line__price"><?= money($line['price'] * $line['qty']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="summary-row"><span>Subtotal</span><span><?= money(Cart::subtotal()) ?></span></div>
            <div class="summary-row"><span>Shipping</span><span><?= Cart::shipping() > 0 ? money(Cart::shipping()) : 'Free' ?></span></div>
            <?php if (TAX_RATE > 0): ?><div class="summary-row"><span>Tax</span><span><?= money(Cart::tax()) ?></span></div><?php endif; ?>
            <div class="summary-row summary-row--total"><span>Total</span><strong><?= money(Cart::total()) ?></strong></div>
        </aside>
    </div>
</section>

<script>
document.querySelectorAll('[data-pay] .opt-chip').forEach(function (chip) {
    chip.addEventListener('click', function () {
        document.querySelectorAll('[data-pay] .opt-chip').forEach(function (c) { c.classList.remove('selected'); });
        chip.classList.add('selected');
        chip.querySelector('input').checked = true;
    });
});
</script>
