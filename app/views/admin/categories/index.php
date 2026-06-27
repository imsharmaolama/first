<?php /** @var array $categories */ ?>
<div style="display:grid;grid-template-columns:1fr 360px;gap:1.5rem;align-items:start">
    <div class="panel" style="margin:0">
        <div class="panel__head"><h3><?= count($categories) ?> Categories</h3></div>
        <?php if (empty($categories)): ?>
            <div class="empty"><?= icon('folder', 70) ?><p>No categories yet.</p></div>
        <?php else: ?>
            <table class="table">
                <thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($categories as $c): ?>
                    <tr>
                        <td><?= icon($c['icon'] ?: 'tag', 38) ?></td>
                        <td style="font-weight:500"><?= e($c['name']) ?></td>
                        <td class="muted"><?= e($c['slug']) ?></td>
                        <td><span class="tag tag--muted"><?= (int) $c['product_count'] ?></span></td>
                        <td>
                            <form action="<?= base_url('admin/categories/delete/' . (int)$c['id']) ?>" method="post" onsubmit="return confirm('Delete this category? Products will be uncategorised.')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn--danger btn--sm"><?= icon('trash', 16) ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel__head"><h3 style="font-size:1.1rem">Add Category</h3></div>
        <div class="panel__body">
            <form action="<?= base_url('admin/categories/store') ?>" method="post" class="form-grid">
                <?= csrf_field() ?>
                <div class="field"><label>Name *</label><input type="text" name="name" required></div>
                <div class="field"><label>Slug (auto if blank)</label><input type="text" name="slug"></div>
                <div class="field"><label>Icon name</label><input type="text" name="icon" value="tag" placeholder="dress, coat, bag, shoe, tag"></div>
                <div class="field"><label>Image URL</label><input type="text" name="image"></div>
                <div class="field"><label>Description</label><textarea name="description" rows="2"></textarea></div>
                <div class="field"><label>Position</label><input type="number" name="position" value="0"></div>
                <button type="submit" class="btn btn--gold"><?= icon('plus', 16) ?> Add Category</button>
            </form>
        </div>
    </div>
</div>
