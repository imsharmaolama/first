<?php /** @var array $user @var array $orders @var int $orderCount */ ?>
<div class="page-banner">
    <div class="container">
        <p class="page-banner__crumbs"><a href="<?= base_url('/') ?>">Home</a> / My Account</p>
        <h1 class="page-banner__title">Hello, <?= e(explode(' ', $user['name'])[0]) ?></h1>
    </div>
</div>

<section class="section section--tight">
    <div class="container">
        <div class="values" style="margin-bottom:2.5rem">
            <div class="value-card" data-reveal><?= icon('receipt', 56) ?><h4><?= (int)$orderCount ?></h4><p>Total orders</p></div>
            <div class="value-card" data-reveal data-delay="1"><?= icon('user', 56) ?><h4 style="font-size:1.2rem"><?= e($user['email']) ?></h4><p>Account email</p></div>
            <div class="value-card" data-reveal data-delay="2"><?= icon('heart', 56) ?><h4>Member</h4><p>Welcome to the atelier</p></div>
            <a href="<?= base_url('logout') ?>" class="value-card" data-reveal data-delay="3" style="text-decoration:none"><?= icon('logout', 56) ?><h4 style="font-size:1.2rem">Sign Out</h4><p>End your session</p></a>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem" data-reveal>
            <h2 style="font-size:1.8rem;margin:0">Recent Orders</h2>
            <a href="<?= base_url('account/orders') ?>" class="btn btn--outline btn--sm">View all</a>
        </div>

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
