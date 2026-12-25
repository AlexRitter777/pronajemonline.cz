<!DOCTYPE html>
<html lang="cs">
<head>
    <?=$this->getMeta(); ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= pronajem\libs\CSRF::createCsrfToken() ?>">
    <base href="/">
    <link rel="icon" type="image/png" href="<?= public_asset('img/favicon.png') ?>">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/gh/StephanWagner/jBox@v1.3.3/dist/jBox.all.min.css" rel="stylesheet">
    <?= vite_tags('src/css/app.css') ?>

    <!-- app.js is shared with the account layout and expects these libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/StephanWagner/jBox@v1.3.3/dist/jBox.all.min.js"></script>
    <?= vite_tags('src/js/app.js') ?>

    <?php require_once APP . "/views/Includes/google_tag.php"; ?>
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
