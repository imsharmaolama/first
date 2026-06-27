<?php /** @var array $order @var array $items */
$statuses = ['pending','processing','shipped','delivered','cancelled']; ?>
<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start">
    <div class="panel" style="margin:0">
        <div class="panel__head">
            <h3>Order <?= e($order['reference']) ?></h3>
            <a href="<?= base_url('admin/orders') ?>" class="btn btn--outline btn--sm">Back</a>
        </div>
        <table class="table">
            <thead><tr><th></th><th>Item</th><th>Variant</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?php if ($it['image']): ?><img src="<?= e($it['image']) ?>" class="thumb" alt="" loading="lazy"><?php endif; ?></td>
                    <td><?= e($it['product_name']) ?></td>
                    <td class="muted"><?= e(trim(($it['size'] ?? '') . ' ' . ($it['color'] ?? ''))) ?: '-' ?></td>
                    <td><?= money($it['price']) ?></td>
                    <td><?= (int) $it['qty'] ?></td>
                    <td><?= money($it['line_total']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="panel__body" style="border-top:1px solid var(--line)">
            <div style="max-width:280px;margin-left:auto">
                <div style="display:flex;justify-content:space-between;padding:.3rem 0"><span class="muted">Subtotal</span><span><?= money($order['subtotal']) ?></span></div>
                <div style="display:flex;justify-content:space-between;padding:.3rem 0"><span class="muted">Shipping</span><span><?= $order['shipping'] > 0 ? money($order['shipping']) : 'Free' ?></span></div>
                <?php if ($order['tax'] > 0): ?><div style="display:flex;justify-content:space-between;padding:.3rem 0"><span class="muted">Tax</span><span><?= money($order['tax']) ?></span></div><?php endif; ?>
                <div style="display:flex;justify-content:space-between;padding:.6rem 0;border-top:1px solid var(--line);font-weight:600;font-size:1.1rem"><span>Total</span><span><?= money($order['total']) ?></span></div>
            </div>
        </div>
    </div>

    <div>
        <div class="panel" style="margin-bottom:1.5rem">
            <div class="panel__head"><h3 style="font-size:1.1rem">Status</h3></div>
            <div class="panel__body">
                <div style="margin-bottom:1rem"><span class="tag tag--<?= e($order['status']) ?>"><?= ucfirst(e($order['status'])) ?></span></div>
                <form action="<?= base_url('admin/orders/status/' . (int)$order['id']) ?>" method="post" class="form-grid">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label>Update status</label>
                        <select name="status">
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn--gold"><?= icon('check', 16) ?> Update</button>
                </form>
            </div>
        </div>
        <div class="panel">
            <div class="panel__head"><h3 style="font-size:1.1rem">Customer</h3></div>
            <div class="panel__body" style="font-size:.9rem;line-height:1.9">
                <strong><?= e($order['customer_name']) ?></strong><br>
                <?= e($order['email']) ?><br>
                <?php if ($order['phone']): ?><?= e($order['phone']) ?><br><?php endif; ?>
                <hr style="border:none;border-top:1px solid var(--line);margin:.6rem 0">
                <?= e($order['address']) ?><br>
                <?= e($order['city']) ?> <?= e($order['postal_code']) ?><br>
                <?= e($order['country']) ?><br>
                <hr style="border:none;border-top:1px solid var(--line);margin:.6rem 0">
                <span class="muted">Payment:</span> <?= strtoupper(e($order['payment_method'])) ?>
                <?php if ($order['notes']): ?><br><span class="muted">Notes:</span> <?= e($order['notes']) ?><?php endif; ?>
            </div>
        </div>
    </div>
</div>
