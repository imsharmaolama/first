<?php /** @var string $content */ $admin = admin_user(); $active = $active ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($pageTitle ?? 'Admin') . ' | ' . APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="admin">
    <aside class="admin-side" id="adminSide">
        <a href="<?= base_url('admin/dashboard') ?>" class="admin-brand">
            <span class="admin-brand__name">Xclusive</span>
            <span class="admin-brand__sub">Admin</span>
        </a>
        <nav class="admin-nav">
            <?php
            $links = [
                ['dashboard',  'admin/dashboard',  'grid',     'Dashboard'],
                ['products',   'admin/products',   'package',  'Products'],
                ['categories', 'admin/categories', 'folder',   'Categories'],
                ['orders',     'admin/orders',     'receipt',  'Orders'],
                ['customers',  'admin/customers',  'users',    'Customers'],
                ['settings',   'admin/settings',   'gear',     'Settings'],
            ];
            foreach ($links as [$key, $href, $ic, $label]): ?>
                <a href="<?= base_url($href) ?>" class="admin-nav__link <?= $active === $key ? 'active' : '' ?>">
                    <?= icon($ic, 32) ?><span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="admin-side__foot">
            <a href="<?= base_url('/') ?>" class="admin-nav__link" target="_blank"><?= icon('home', 32) ?><span>View Store</span></a>
            <a href="<?= base_url('admin/logout') ?>" class="admin-nav__link"><?= icon('logout', 32) ?><span>Sign Out</span></a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-top">
            <button class="icon-btn admin-burger" id="adminBurger" aria-label="Menu"><?= icon('menu', 30) ?></button>
            <h1 class="admin-top__title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="admin-top__user">
                <?= icon('user', 36) ?>
                <span><?= e($admin['name'] ?? 'Admin') ?></span>
            </div>
        </header>

        <?php if ($msg = flash('success')): ?><div class="admin-flash admin-flash--ok"><?= icon('check', 22) ?> <?= e($msg) ?></div><?php endif; ?>
        <?php if ($msg = flash('error')): ?><div class="admin-flash admin-flash--err"><?= icon('warning', 22) ?> <?= e($msg) ?></div><?php endif; ?>

        <div class="admin-content">
            <?= $content ?>
        </div>
    </div>
</div>
<script>
document.getElementById('adminBurger')?.addEventListener('click', function () {
    document.getElementById('adminSide').classList.toggle('open');
});
</script>
</body>
</html>
