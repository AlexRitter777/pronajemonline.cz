<?php
/**
 * Title, period and parties.
 * Expects $title, $input, $e, $periodLabel, $periodValue, $periodNote and $facts (label => value, empty values are skipped).
 */
$facts = array_filter($facts);
?>
<h1><?= $e($title) ?></h1>
<?php if($periodValue): ?>
    <div class="period"><?= $periodLabel ?> <strong><?= $periodValue ?></strong> <span class="muted"><?= $periodNote ?></span></div>
<?php endif; ?>

<table class="parties">
    <tr>
        <td>
            <div class="label">Pronajímatel</div>
            <strong><?= $e($input->landlordName) ?></strong><br>
            <?= $e($input->landlordAddress) ?>
        </td>
        <td>
            <div class="label">Nájemník</div>
            <strong><?= $e($input->tenantName) ?></strong><br>
            <?= $e($input->tenantAddress) ?>
        </td>
        <td>
            <div class="label">Nemovitost</div>
            <strong><?= $e($input->propertyType) ?></strong><br>
            <?= $e($input->propertyAddress) ?>
        </td>
    </tr>
</table>

<?php if($facts): ?>
    <table class="parties facts">
        <tr>
            <?php foreach($facts as $label => $value): ?>
                <td><div class="label"><?= $label ?></div><?= $e($value) ?></td>
            <?php endforeach; ?>
            <?php for($i = count($facts); $i < 3; $i++): ?>
                <td></td>
            <?php endfor; ?>
        </tr>
    </table>
<?php endif; ?>
