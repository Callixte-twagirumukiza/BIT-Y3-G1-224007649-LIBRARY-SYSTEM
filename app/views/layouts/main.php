<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? $config['app_name']) ?></title>
    <link rel="stylesheet" href="<?= esc($config['base_url']) ?>/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?>">
</head>
<body data-base-url="<?= esc($config['base_url']) ?>">
<?php require __DIR__ . '/header.php'; ?>
<main class="app-main">
    <?= $content ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="<?= esc($config['base_url']) ?>/assets/js/app.js?v=<?= filemtime(__DIR__ . '/../../../public/assets/js/app.js') ?>"></script>
</body>
</html>
