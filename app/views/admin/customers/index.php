<?php /** @var array $customers */ ?>
<div class="panel">
    <div class="panel__head"><h3><?= count($customers) ?> Customers</h3></div>
    <?php if (empty($customers)): ?>
        <div class="empty"><?= icon('users', 70) ?><p>No customers yet.</p></div>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Lifetime</th><th>Joined</th></tr></thead>
            <tbody>
            <?php foreach ($customers as $c): ?>
                <tr>
                    <td style="font-weight:500"><?= e($c['name']) ?></td>
                    <td><?= e($c['email']) ?></td>
                    <td class="muted"><?= e($c['phone'] ?: '-') ?></td>
                    <td><span class="tag tag--muted"><?= (int) $c['order_count'] ?></span></td>
                    <td><?= money($c['lifetime']) ?></td>
                    <td class="muted"><?= e(date('M j, Y', strtotime($c['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
