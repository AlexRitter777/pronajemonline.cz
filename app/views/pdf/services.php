<?php
require __DIR__ . '/partials/formatters.php';

$rentMonths = number($result->rentMonths) . ' měs';
$calcMonths = number($result->calcMonths) . ' měs';

$periodLabel = 'Období vyúčtování';
$periodValue = $period($input->rentStartDate, $input->rentFinishDate);
$periodNote = "({$rentMonths})";
$facts = [
    'Správce domu' => $input->adminName,
    'Referenční období správce' => $period($input->calcStartDate, $input->calcFinishDate),
];
$note = $input->advancedPaymentsDesc;
$terms = [
    ['', 'Uhrazené zálohy', $input->advancedPayments],
    ['−', 'Náklady celkem', $result->allCostsCorrectionTotal['commonCosts']],
];

$labels = [
    'services' => 'Náklady na služby',
    'hotWater' => 'Teplá užitková voda (TUV)',
    'coldWater' => 'Studená užitková voda (SUV)',
    'heating' => 'Ústřední topení (ÚT)',
];
// Only the utilities used in the settlement
$utilities = array_filter([
    'hotWater' => $input->constHotWaterPrice || $input->hotWaterPrice ? $result->hotWaterTotal['commonCosts'] : null,
    'coldWater' => $input->coldWaterPrice || $input->coldForHotWaterPrice ? $result->coldWaterTotal['commonCosts'] : null,
    'heating' => $input->constHeatingPrice || $result->heatingPrice ? $result->heatingTotal['commonCosts'] : null,
], static fn(?float $total): bool => $total !== null);

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/result.php';
?>

<h2>Náklady za období nájmu</h2>
<table class="data">
    <thead>
    <tr>
        <th style="width: 34%">Položka</th>
        <th class="num" style="width: 20%">Referenční období<br>správce, <?= $calcMonths ?></th>
        <th class="num" style="width: 27%">Výpočet<br>za měsíc × počet měsíců</th>
        <th class="num" style="width: 19%">Období vyúčtování<br><?= $rentMonths ?></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($input->pausalniNaklad as $index => $expense): ?>
        <tr>
            <td><?= $e($expense) ?></td>
            <td class="num"><?= $money($input->servicesCost[$index]) ?></td>
            <td class="num"><?= $money($result->oneCostPerPeriod[$index]) ?> × <?= $rentMonths ?></td>
            <td class="num"><?= $money($result->oneCostRent[$index]) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr class="subtotal">
        <td>Služby celkem</td>
        <td class="num"><?= $money($result->servicesCostTotal['commonCosts']) ?></td>
        <td class="num"><?= $money($result->servicesCostTotal['costsPerPeriod']) ?> × <?= $rentMonths ?></td>
        <td class="num"><?= $money($result->servicesCostRentTotal) ?></td>
    </tr>
    <?php foreach($utilities as $key => $total): ?>
        <tr>
            <td><?= $labels[$key] ?></td>
            <td class="num">—</td>
            <td class="num"><a href="#priloha-1">viz příloha 1</a></td>
            <td class="num"><?= $money($total) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr class="total">
        <td>Celkové náklady</td>
        <td></td>
        <td></td>
        <td class="num"><?= $money($result->allCostsTotal['commonCosts']) ?></td>
    </tr>
    </tbody>
</table>

<?php if($result->hasPriceCorrection): ?>
    <h2>Korekce</h2>
    <table class="data">
        <thead>
        <tr>
            <th style="width: 40%">Položka</th>
            <th class="num" style="width: 22%">Před korekcí</th>
            <th class="num" style="width: 14%">Korekce</th>
            <th class="num" style="width: 24%">Částka korekce</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($result->priceCorrectionRows as $correction): ?>
            <tr>
                <td><?= $labels[$correction['key']] ?></td>
                <td class="num"><?= $money($correction['before']) ?></td>
                <td class="num"><?= $amount($correction['percent']) ?> %</td>
                <td class="num"><?= $money($correction['correction']) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td>Korekce celkem</td>
            <td></td>
            <td></td>
            <td class="num"><?= $money($result->priceCorrectionTotal['commonCosts']) ?></td>
        </tr>
        <tr class="total">
            <td>Náklady po korekci</td>
            <td></td>
            <td></td>
            <td class="num"><?= $money($result->allCostsCorrectionTotal['commonCosts']) ?></td>
        </tr>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/partials/issued-at.php'; ?>

<?php if($utilities || $input->appMeters): ?>
    <div class="page-break"></div>
    <?php require __DIR__ . '/partials/services-appendix.php'; ?>
<?php endif; ?>
