<!DOCTYPE html>
<html lang="cs">
<head>
    <?=$this->getMeta(); ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php // Only pages with a canonical address are open to search engines ?>
    <?php if (isset($canonicalPath)): ?>
        <link rel="canonical" href="<?= htmlspecialchars(rtrim(PATH, '/') . '/' . $canonicalPath) ?>">
    <?php else: ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>
    <meta name="csrf-token" content="<?= pronajem\libs\CSRF::createCsrfToken() ?>">
    <base href="/">
    <link rel="icon" type="image/png" href="<?= public_asset('img/favicon.png') ?>">
    <?= vite_tags('src/css/app.css') ?>
    <?= vite_tags('src/js/app.js') ?>
</head>
<body class="guest-page">

<header class="guest-header">
    <?= $logo; ?>
</header>

<main class="guest-content">
    <?php flash(); ?>
    <?= $content; ?>
</main>

<?= $footer; ?>

</body>
</html>
