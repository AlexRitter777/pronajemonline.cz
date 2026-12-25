<?php
/**
 * Layout for documents rendered with DomPdf (template only, PDF export is not implemented yet).
 *
 * DomPdf notes: use a font with Czech characters (the bundled "DejaVu Sans"),
 * local images and simple block/table markup, no flexbox and no JavaScript.
 */
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <?=$this->getMeta(); ?>
</head>
<body>
<?= $content; ?>
</body>
</html>
