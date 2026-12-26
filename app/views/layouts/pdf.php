<?php
/**
 * Layout of documents rendered by app\Support\PdfRenderer. Expects $title and $content.
 *
 * DomPdf notes: styles are in src/css/pdf.css (read from the disk, not built by Vite),
 * local images and simple block/table markup, no flexbox and no JavaScript.
 * Page numbers and the heading of the following pages are drawn by PdfRenderer.
 */
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= ROOT ?>/src/css/pdf.css">
</head>
<body>
<div class="footer">
    <img src="<?= WWW ?>/img/logo.png" alt="">
    <strong>Vyúčtováno!</strong>
    <a href="https://vyuctovano.cz">vyuctovano.cz</a>
</div>
<?= $content ?>
</body>
</html>
