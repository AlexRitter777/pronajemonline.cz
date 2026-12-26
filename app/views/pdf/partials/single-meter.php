<?php
/**
 * Settlement with a single meter: electricity and universal.
 * Expects $title, $result, $input, $updatedAt and
 * $supplier [label, name], $meter [medium, number, initial, end], $unit,
 * $prices [month => [label, price], unit => [label, price], add => [label, price]].
 */
require __DIR__ . '/formatters.php';

$periodLabel = 'Období vyúčtování';
$periodValue = $period($input->rentStartDate, $input->rentFinishDate);
$periodNote = '(' . number($result->rentMonths) . ' měs)';
$facts = [$supplier[0] => $supplier[1]];
$note = $input->advancedPaymentsDesc;
$terms = [
    ['', 'Uhrazené zálohy', $input->advancedPayments],
    ['−', 'Náklady celkem', $result->allCostsTotal['commonCosts']],
];
[$medium, $meterNumber, $initialValue, $endValue] = $meter;

require __DIR__ . '/header.php';
require __DIR__ . '/result.php';
?>

<h2>Odečet měřidla</h2>
<table class="data">
    <thead>
    <tr>
        <th style="width: 22%">Médium</th>
        <th style="width: 22%">Výrobní číslo</th>
        <th class="num" style="width: 18%">Počáteční</th>
        <th class="num" style="width: 18%">Konečný</th>
        <th class="num" style="width: 20%">Spotřeba</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td><?= $medium ?></td>
        <td><?= $e($meterNumber) ?></td>
        <td class="num"><?= $precise($initialValue) ?></td>
        <td class="num"><?= $precise($endValue) ?></td>
        <td class="num"><?= $precise($result->consumption) ?> <?= $unit ?></td>
    </tr>
    </tbody>
</table>
<?php if($input->originMeterStart || $input->originMeterEnd): ?>
    <div class="note">
        Zdroj počátečního stavu: <?= $e($input->originMeterStart ?: '—') ?>.
        Zdroj konečného stavu: <?= $e($input->originMeterEnd ?: '—') ?>.
    </div>
<?php endif; ?>

<h2>Náklady</h2>
<table class="data">
    <thead>
    <tr>
        <th style="width: 40%">Položka</th>
        <th class="num" style="width: 20%">Množství</th>
        <th class="num" style="width: 18%">Jednotková cena</th>
        <th class="num" style="width: 22%">Celkem</th>
    </tr>
    </thead>
    <tbody>
    <?php if($prices['month'][1]): ?>
        <tr>
            <td><?= $prices['month'][0] ?></td>
            <td class="num"><?= number($result->rentMonths) ?> měs</td>
            <td class="num"><?= $precise($prices['month'][1]) ?> Kč</td>
            <td class="num"><?= $money($result->monthlyTotal) ?></td>
        </tr>
    <?php endif; ?>
    <?php if($prices['unit'][1]): ?>
        <tr>
            <td><?= $prices['unit'][0] ?></td>
            <td class="num"><?= $precise($result->consumption) ?> <?= $unit ?></td>
            <td class="num"><?= $precise($prices['unit'][1]) ?> Kč</td>
            <td class="num"><?= $money($result->consumptionTotal) ?></td>
        </tr>
    <?php endif; ?>
    <?php if($prices['add'][1]): ?>
        <tr>
            <td><?= $e($prices['add'][0] ?: 'Jiné náklady') ?></td>
            <td class="num">—</td>
            <td class="num">—</td>
            <td class="num"><?= $money($prices['add'][1]) ?></td>
        </tr>
    <?php endif; ?>
    <tr class="total">
        <td>Celkové náklady</td>
        <td></td>
        <td></td>
        <td class="num"><?= $money($result->allCostsTotal['commonCosts']) ?></td>
    </tr>
    </tbody>
</table>

<?php require __DIR__ . '/issued-at.php'; ?>
