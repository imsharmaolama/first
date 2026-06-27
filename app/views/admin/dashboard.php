<?php /** @var array $stats @var int $productCount @var int $customerCount @var array $recentOrders @var array $lowStock */ ?>

<div class="stat-grid">
    <div class="stat-card"><?= icon('chart', 52) ?><div><div class="stat-card__val"><?= money($stats['revenue']) ?></div><div class="stat-card__label">Total revenue</div></div></div>
    <div class="stat-card"><?= icon('receipt', 52) ?><div><div class="stat-card__val"><?= (int) $stats['orders'] ?></div><div class="stat-card__label">Orders (<?= (int) $stats['pending'] ?> pending)</div></div></div>
    <div class="stat-card"><?= icon('package', 52) ?><div><div class="stat-card__val"><?= (int) $productCount ?></div><div class="stat-card__label">Products</div></div></div>
    <div class="stat-card"><?= icon('users', 52) ?><div><div class="stat-card__val"><?= (int) $customerCount ?></div><div class="stat-card__label">Customers</div></div></div>
</div>

<div class="panel">
    <div class="panel__head">
        <h3>Recent Orders</h3>
        <a href="<?= base_url('admin/orders') ?>" class="btn btn--outline btn--sm">View all</a>
    </div>
    <?php if (empty($recentOrders)): ?>
        <div class="empty"><?= icon('receipt', 70) ?><p>No orders yet.</p></div>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Reference</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
                <tr>
                    <td style="font-weight:500"><?= e($o['reference']) ?></td>
                    <td><?= e($o['customer_name']) ?></td>
                    <td><?= e(date('M j, Y', strtotime($o['created_at']))) ?></td>
                    <td><?= money($o['total']) ?></td>
                    <td><span class="tag tag--<?= e($o['status']) ?>"><?= ucfirst(e($o['status'])) ?></span></td>
                    <td><a href="<?= base_url('admin/orders/view/' . (int)$o['id']) ?>" class="btn btn--outline btn--sm"><?= icon('eye', 18) ?> View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="panel">
    <div class="panel__head"><h3>Low Stock Watch</h3><a href="<?= base_url('admin/products') ?>" class="btn btn--outline btn--sm">Manage</a></div>
    <table class="table">
        <thead><tr><th>Product</th><th>Stock remaining</th></tr></thead>
        <tbody>
        <?php foreach ($lowStock as $p): ?>
            <tr>
                <td><?= e($p['name']) ?></td>
                <td><span class="tag <?= $p['stock'] <= 5 ? 'tag--cancelled' : 'tag--muted' ?>"><?= (int) $p['stock'] ?> in stock</span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
