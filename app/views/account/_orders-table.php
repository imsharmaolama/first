<?php /** @var array $orders */ ?>
<div class="summary-card" style="position:static;padding:0;overflow:hidden" data-reveal>
    <table class="cart-table" style="margin:0">
        <thead>
            <tr style="background:var(--bg-2)">
                <th style="padding-left:1.5rem">Reference</th>
                <th>Date</th>
                <th>Total</th>
                <th style="padding-right:1.5rem">Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td style="padding-left:1.5rem;font-weight:500"><?= e($o['reference']) ?></td>
                <td><?= e(date('M j, Y', strtotime($o['created_at']))) ?></td>
                <td><?= money($o['total']) ?></td>
                <td style="padding-right:1.5rem"><span class="badge badge--<?= e($o['status']) ?>" style="background:var(--ink)"><?= ucfirst(e($o['status'])) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
