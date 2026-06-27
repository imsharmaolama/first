<?php /** @var array $products */ ?>
<div class="panel">
    <div class="panel__head">
        <h3><?= count($products) ?> Products</h3>
        <a href="<?= base_url('admin/products/create') ?>" class="btn btn--gold"><?= icon('plus', 18) ?> Add Product</a>
    </div>
    <?php if (empty($products)): ?>
        <div class="empty"><?= icon('package', 70) ?><p>No products yet.</p><a href="<?= base_url('admin/products/create') ?>" class="btn btn--gold"><?= icon('plus', 18) ?> Add your first product</a></div>
    <?php else: ?>
        <table class="table">
            <thead><tr><th></th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Flags</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="<?= e($p['image']) ?>" alt="" class="thumb" loading="lazy"></td>
                    <td style="font-weight:500"><?= e($p['name']) ?><br><span class="muted" style="font-size:.75rem"><?= e($p['sku']) ?></span></td>
                    <td><?= e($p['category_name'] ?? '-') ?></td>
                    <td><?= money($p['price']) ?></td>
                    <td><span class="tag <?= $p['stock'] <= 5 ? 'tag--cancelled' : 'tag--muted' ?>"><?= (int) $p['stock'] ?></span></td>
                    <td>
                        <?php if ($p['is_active']): ?><span class="tag tag--delivered">Active</span><?php else: ?><span class="tag tag--muted">Hidden</span><?php endif; ?>
                        <?php if ($p['is_featured']): ?><span class="tag tag--processing">Featured</span><?php endif; ?>
                    </td>
                    <td>
                        <div class="row-actions">
                            <a href="<?= base_url('admin/products/edit/' . (int)$p['id']) ?>" class="btn btn--outline btn--sm"><?= icon('edit', 16) ?></a>
                            <form action="<?= base_url('admin/products/delete/' . (int)$p['id']) ?>" method="post" onsubmit="return confirm('Delete this product?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn--danger btn--sm"><?= icon('trash', 16) ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
