<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / <?= e($heading) ?></p>
        <h1 class="page-banner__title"><?= e($heading) ?></h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container prose" data-reveal>
        <h2>Shipping</h2>
        <p>We offer complimentary express shipping on all orders over <?= money(FREE_SHIPPING_THRESHOLD) ?>. Orders below that threshold ship at a flat rate of <?= money(FLAT_SHIPPING_RATE) ?>. Most pieces are dispatched within 1-2 business days.</p>
        <h2>Returns &amp; Exchanges</h2>
        <p>Full-price pieces may be returned within 30 days of delivery, unworn and with tags attached. To begin a return, contact our team with your order reference and we will share a prepaid label.</p>
        <h2>Made-to-Order</h2>
        <p>Selected couture pieces are crafted to order and may require additional time. Estimated dispatch dates are noted on each product page.</p>
        <p style="margin-top:2rem"><a href="<?= base_url('page/contact') ?>" class="btn btn--outline">Contact Support</a></p>
    </div>
</section>
