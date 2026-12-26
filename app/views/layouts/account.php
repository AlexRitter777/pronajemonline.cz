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
    <?= vite_tags('src/css/app.css') ?>
    <?php if(isset($settlementCalcPath)): ?>
        <?= vite_tags('src/css/calculations.css') ?>
    <?php endif; ?>
    <?= vite_tags('src/js/app.js') ?>
    <link rel="stylesheet" type="text/css" href="fonts/Fontawesome/fontawesome-free/css/all.min.css">
    <?php require_once APP . "/views/Includes/google_tag.php"; ?>

</head>



<body>
<div id="opacity" class="opacity-for-loader">

    <?= $header;?>

    <section class="content user-content">
        <div class="left-side-bar main"><?= $left_side_bar; ?></div>
        <div class="center-content main">
            <?php flash(); ?>
            <?= $content; ?>
        </div>

        <?php require_once APP . "/views/Includes/spinner.php"; ?>

    </section>

    <?= $footer ?>

</div>

</body>
</html>
