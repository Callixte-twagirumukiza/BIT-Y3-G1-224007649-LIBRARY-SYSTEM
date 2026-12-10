<?php
$statusCode = http_response_code();
if (!$statusCode || $statusCode < 400) {
    $statusCode = 404;
}
$title = $title ?? 'Page Not Found';
$message = $message ?? 'The requested page does not exist.';
$config = $GLOBALS['config'] ?? [];
$baseUrl = $config['base_url'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc((string) $title) ?></title>
    <link rel="stylesheet" href="<?= esc($baseUrl) ?>/assets/css/style.css">
</head>
<body>
<main>
    <h1><?= esc((string) $title) ?></h1>
    <p><?= esc((string) $message) ?></p>
    <p><a href="<?= esc($baseUrl) ?>/">Return to the application</a></p>
</main>
</body>
</html>
