<?php /** @var array $orders */ ?>
<div class="panel">
    <div class="panel__head"><h3><?= count($orders) ?> Orders</h3></div>
    <?php if (empty($orders)): ?>
        <div class="empty"><?= icon('receipt', 70) ?><p>No orders yet.</p></div>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td style="font-weight:500"><?= e($o['reference']) ?></td>
                    <td><?= e($o['customer_name']) ?><br><span class="muted" style="font-size:.75rem"><?= e($o['email']) ?></span></td>
                    <td><?= (int) $o['item_count'] ?></td>
                    <td><?= e(date('M j, Y', strtotime($o['created_at']))) ?></td>
                    <td><?= money($o['total']) ?></td>
                    <td><span class="tag tag--<?= e($o['status']) ?>"><?= ucfirst(e($o['status'])) ?></span></td>
                    <td><a href="<?= base_url('admin/orders/view/' . (int)$o['id']) ?>" class="btn btn--outline btn--sm"><?= icon('eye', 16) ?> View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
