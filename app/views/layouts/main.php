<?php
/** @var string $content */
$pageTitle = $pageTitle ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ? $pageTitle . ' | ' . APP_NAME : APP_NAME) ?></title>
    <meta name="description" content="<?= e(Setting::get('hero_subtitle', 'Hand-crafted couture fashion.')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="scroll-progress" id="scrollProgress"></div>
<?php require dirname(__DIR__) . '/partials/header.php'; ?>

<main id="top">
    <?= $content ?>
</main>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
<?php require dirname(__DIR__) . '/partials/cart-drawer.php'; ?>

<script src="<?= asset('js/app.js') ?>" defer></script>
</body>
</html>
