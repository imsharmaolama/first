<?php
/** @var ?array $product @var array $categories */
$isEdit = $product !== null;
$action = $isEdit ? base_url('admin/products/update/' . (int)$product['id']) : base_url('admin/products/store');
$v = fn($k, $d = '') => e($product[$k] ?? $d);
?>
<div class="panel">
    <div class="panel__head">
        <h3><?= $isEdit ? 'Edit Product' : 'Add Product' ?></h3>
        <a href="<?= base_url('admin/products') ?>" class="btn btn--outline btn--sm">Back</a>
    </div>
    <div class="panel__body">
        <form action="<?= $action ?>" method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-grid form-grid--2">
                <div class="field"><label>Name *</label><input type="text" name="name" value="<?= $v('name') ?>" required></div>
                <div class="field"><label>Slug (auto if blank)</label><input type="text" name="slug" value="<?= $v('slug') ?>"></div>
                <div class="field">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">- None -</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= ($product['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label>SKU</label><input type="text" name="sku" value="<?= $v('sku') ?>"></div>
                <div class="field"><label>Price *</label><input type="number" step="0.01" name="price" value="<?= $v('price') ?>" required></div>
                <div class="field"><label>Compare-at Price</label><input type="number" step="0.01" name="compare_price" value="<?= $v('compare_price') ?>"></div>
                <div class="field"><label>Stock</label><input type="number" name="stock" value="<?= $v('stock', '0') ?>"></div>
                <div class="field"><label>Main Image URL</label><input type="text" name="image" value="<?= $v('image') ?>"></div>
            </div>

            <div class="field"><label>Short Description</label><input type="text" name="short_desc" value="<?= $v('short_desc') ?>"></div>
            <div class="field"><label>Full Description</label><textarea name="description" rows="4"><?= $v('description') ?></textarea></div>

            <div class="form-grid form-grid--2">
                <div class="field"><label>Gallery Image URLs (comma separated)</label><input type="text" name="gallery" value="<?= $v('gallery') ?>"></div>
                <div class="field"><label>Sizes (comma separated)</label><input type="text" name="sizes" value="<?= $v('sizes') ?>" placeholder="XS,S,M,L"></div>
                <div class="field"><label>Colours (comma separated)</label><input type="text" name="colors" value="<?= $v('colors') ?>" placeholder="Black,Ivory"></div>
            </div>

            <div class="form-grid form-grid--2">
                <div class="field field--check"><input type="checkbox" name="is_active" id="ia" <?= !$isEdit || $product['is_active'] ? 'checked' : '' ?>><label for="ia">Active (visible in store)</label></div>
                <div class="field field--check"><input type="checkbox" name="is_featured" id="if" <?= $isEdit && $product['is_featured'] ? 'checked' : '' ?>><label for="if">Featured on homepage</label></div>
                <div class="field field--check"><input type="checkbox" name="is_new" id="in" <?= $isEdit && $product['is_new'] ? 'checked' : '' ?>><label for="in">Mark as "New"</label></div>
            </div>

            <div><button type="submit" class="btn btn--gold"><?= icon('check', 18) ?> <?= $isEdit ? 'Save Changes' : 'Create Product' ?></button></div>
        </form>
    </div>
</div>
