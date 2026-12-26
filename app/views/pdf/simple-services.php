<?php
require __DIR__ . '/partials/formatters.php';

$periodLabel = 'Období vyúčtování';
$periodValue = "rok {$input->rentYearDate}";
$periodNote = '(12 měs)';
$facts = ['Správce domu' => $input->adminName];
$note = $input->advancedPaymentsDesc;
$terms = [
    ['', 'Uhrazené zálohy', $input->advancedPayments],
    ['−', 'Náklady celkem', $result->servicesCostTotal['commonCosts']],
];

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/result.php';
?>

<h2>Náklady</h2>
<table class="data">
    <thead>
    <tr>
        <th style="width: 52%">Položka</th>
        <th class="num" style="width: 24%">Za měsíc</th>
        <th class="num" style="width: 24%">Za rok</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach($input->pausalniNaklad as $index => $expense): ?>
        <tr>
            <td><?= $e($expense) ?></td>
            <td class="num"><?= $money($result->oneCostPerPeriod[$index]) ?></td>
            <td class="num"><?= $money($input->servicesCost[$index]) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr class="total">
        <td>Celkové náklady</td>
        <td class="num plain"><?= $money($result->servicesCostTotal['costsPerPeriod']) ?></td>
        <td class="num"><?= $money($result->servicesCostTotal['commonCosts']) ?></td>
    </tr>
    </tbody>
</table>

<?php require __DIR__ . '/partials/issued-at.php'; ?>
