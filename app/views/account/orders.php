<?php /** @var array $user @var array $orders */ ?>
<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('account') ?>">My Account</a> / Orders</p>
        <h1 class="page-banner__title">Order History</h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container">
        <?php if (empty($orders)): ?>
            <div class="empty-state" data-reveal>
                <?= icon('package', 90) ?>
                <p>You have no orders yet.</p>
                <a href="<?= base_url('shop') ?>" class="btn btn--dark">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php require dirname(__DIR__) . '/account/_orders-table.php'; ?>
        <?php endif; ?>
    </div>
</section>
