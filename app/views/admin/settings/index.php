<?php /** @var array $settings */ $s = fn($k) => e($settings[$k] ?? ''); ?>
<div class="panel">
    <div class="panel__head"><h3>Store Settings</h3></div>
    <div class="panel__body">
        <form action="<?= base_url('admin/settings') ?>" method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-grid form-grid--2">
                <div class="field"><label>Store Email</label><input type="email" name="store_email" value="<?= $s('store_email') ?>"></div>
                <div class="field"><label>Store Phone</label><input type="text" name="store_phone" value="<?= $s('store_phone') ?>"></div>
            </div>
            <div class="field"><label>Store Address</label><input type="text" name="store_address" value="<?= $s('store_address') ?>"></div>
            <div class="field"><label>Instagram URL</label><input type="text" name="instagram" value="<?= $s('instagram') ?>"></div>

            <hr style="border:none;border-top:1px solid var(--line);margin:.5rem 0">
            <h3 style="font-size:1.1rem;margin:0">Homepage</h3>
            <div class="field"><label>Announcement Bar</label><input type="text" name="announcement" value="<?= $s('announcement') ?>"></div>
            <div class="field"><label>Hero Title</label><input type="text" name="hero_title" value="<?= $s('hero_title') ?>"></div>
            <div class="field"><label>Hero Subtitle</label><textarea name="hero_subtitle" rows="2"><?= $s('hero_subtitle') ?></textarea></div>

            <div><button type="submit" class="btn btn--gold"><?= icon('check', 18) ?> Save Settings</button></div>
        </form>
    </div>
</div>
