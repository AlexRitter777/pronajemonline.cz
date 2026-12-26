<?php
/**
 * Appendix of the services settlement: meter readings and calculation of water and heating.
 * Expects variables of pdf/services.php.
 */
use app\Enums\MeterType;

$rowsOf = static fn(MeterType $type): array => array_keys(array_filter(
    $input->appMeters,
    static fn(string $meter): bool => str_contains($meter, $type->label())
));
// Heating rows are rounded with the coefficient, water is calculated from the exact readings
$reading = static fn(int $index): string => str_contains($input->appMeters[$index], MeterType::HEATING->label())
    ? $amount($result->diffMetersValues['final'][$index])
    : $precise($result->diffMetersValues['noCoeff'][$index]);

$readingTotals = array_filter([
    ['meters' => $rowsOf(MeterType::HOT_WATER), 'label' => $labels['hotWater'], 'total' => $precise($result->hotWaterSum) . ' m³'],
    ['meters' => $rowsOf(MeterType::COLD_WATER), 'label' => $labels['coldWater'], 'total' => $precise($result->coldWaterSum) . ' m³'],
    ['meters' => $rowsOf(MeterType::HEATING), 'label' => $labels['heating'], 'total' => $amount($result->heatingSum) . ' jedn.'],
], static fn(array $row): bool => $row['meters'] !== []);

// Rows of the calculation tables: [label, calculation, value, is result]
$fixedPart = static fn(float $price, array $total, float $rentTotal): array => $price ? [
    ['Základní složka za referenční období', '—', $money($price), false],
    ['Základní složka za měsíc', "{$money($price)} / {$calcMonths}", $money($total['costsPerPeriod']), false],
    ['Základní složka za období vyúčtování', "{$money($total['costsPerPeriod'])} × {$rentMonths}", $money($rentTotal), true],
] : [];
$consumedPart = static fn(string $label, float $price, string $quantity, string $unit, float $total): array => $price ? [
    ["{$label}, cena za {$unit}", '—', "{$precise($price)} Kč", false],
    ["{$label} za období vyúčtování", "{$precise($price)} Kč × {$quantity} {$unit}", $money($total), true],
] : [];

$tables = [];

if (isset($utilities['hotWater'])) {
    $tables[] = [
        'title' => $labels['hotWater'],
        'rows' => [
            ...$fixedPart($input->constHotWaterPrice, $result->hotWaterConstTotal, $result->hotWaterConstRentTotal),
            ...$consumedPart('Spotřební složka', $input->hotWaterPrice, $precise($result->hotWaterSum), 'm³', $result->hotWaterVarTotal),
        ],
        'totalLabel' => 'TUV celkem',
        'parts' => [$result->hotWaterConstRentTotal, $result->hotWaterVarTotal],
        'total' => $result->hotWaterTotal['commonCosts'],
    ];
}

if (isset($utilities['coldWater'])) {
    $tables[] = [
        'title' => $labels['coldWater'],
        'rows' => [
            ...$consumedPart('Spotřeba SUV', $input->coldWaterPrice, $precise($result->coldWaterSum), 'm³', $result->coldWaterVarTotal),
            ...$consumedPart('SUV pro přípravu TUV', $input->coldForHotWaterPrice, $precise($result->hotWaterSum), 'm³', $result->coldForHotWaterVarTotal),
        ],
        'totalLabel' => 'SUV celkem',
        'parts' => [$result->coldWaterVarTotal, $result->coldForHotWaterVarTotal],
        'total' => $result->coldWaterTotal['commonCosts'],
    ];
}

if (isset($utilities['heating'])) {
    // The same condition as in ServicesSettlementCalculator
    $isPriceCalculated = !($input->heatingPrice > 0) && $result->heatingPrice > 0;
    $buildingConsumption = $amount($input->heatingYearSum) . ' jedn.';

    $tables[] = [
        'title' => $labels['heating'],
        'rows' => [
            ...$fixedPart($input->constHeatingPrice, $result->heatingConstTotal, $result->heatingConstRentTotal),
            ...($isPriceCalculated ? [
                ['Korigovaná spotřební složka (podle správce)', '—', $money($input->changedHeatingCosts), false],
                ['Celoroční spotřeba objektu', '—', $buildingConsumption, false],
                ['Vypočítaná cena za jednotku', "{$money($input->changedHeatingCosts)} / {$buildingConsumption}", $money($result->heatingPrice), false],
                ['Spotřební složka za období vyúčtování', "{$money($result->heatingPrice)} × {$amount($result->heatingSum)} jedn.", $money($result->heatingVarTotal), true],
            ] : $consumedPart('Spotřební složka', $result->heatingPrice, $amount($result->heatingSum), 'jedn.', $result->heatingVarTotal)),
        ],
        'totalLabel' => 'ÚT celkem',
        'parts' => [$result->heatingConstRentTotal, $result->heatingVarTotal],
        'total' => $result->heatingTotal['commonCosts'],
    ];
}
?>

<h1 id="priloha-1" class="appendix-title">Příloha 1: Podrobný výpočet</h1>

<?php if($input->appMeters): ?>
    <h2>Odečty měřidel</h2>
    <table class="data">
        <thead>
        <tr>
            <th style="width: 25%">Měřidlo</th>
            <th style="width: 15%">Výrobní číslo</th>
            <th class="num" style="width: 12%">Počáteční</th>
            <th class="num" style="width: 12%">Konečný</th>
            <th class="num" style="width: 11%">Rozdíl</th>
            <th class="num" style="width: 10%">Koef.</th>
            <th class="num" style="width: 15%">Pro výpočet</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($input->appMeters as $index => $meter): ?>
            <tr>
                <td><?= $e($meter) ?></td>
                <td><?= $e($input->meterNumber[$index] ?? '') ?></td>
                <td class="num"><?= $precise($input->initialValue[$index]) ?></td>
                <td class="num"><?= $precise($input->endValue[$index]) ?></td>
                <td class="num"><?= $precise($result->diffMetersValues['noCoeff'][$index]) ?></td>
                <td class="num"><?= $result->diffMetersValues['coeffView'][$index] ?></td>
                <td class="num"><?= $reading($index) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if($input->originMeterStart || $input->originMeterEnd): ?>
        <div class="note">
            Zdroj počátečních stavů: <?= $e($input->originMeterStart ?: '—') ?>.
            Zdroj konečných stavů: <?= $e($input->originMeterEnd ?: '—') ?>.
        </div>
    <?php endif; ?>

    <h2>Souhrnné odečty měřidel</h2>
    <table class="data">
        <thead>
        <tr>
            <th style="width: 40%">Médium</th>
            <th class="num" style="width: 38%">Výpočet</th>
            <th class="num" style="width: 22%">Spotřeba</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($readingTotals as $row): ?>
            <tr>
                <td><?= $row['label'] ?></td>
                <td class="num wrap"><?= implode(' + ', array_map($reading, $row['meters'])) ?></td>
                <td class="num"><strong><?= $row['total'] ?></strong></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php foreach($tables as $table): ?>
    <?php $parts = array_filter($table['parts']); ?>
    <div class="keep">
        <h2><?= $table['title'] ?></h2>
        <table class="data">
            <thead>
            <tr>
                <th style="width: 46%">Položka</th>
                <th class="num" style="width: 32%">Výpočet</th>
                <th class="num" style="width: 22%">Hodnota</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach($table['rows'] as [$label, $calculation, $value, $isResult]): ?>
                <tr class="<?= $isResult ? 'subtotal' : '' ?>">
                    <td><?= $label ?></td>
                    <td class="num"><?= $calculation ?></td>
                    <td class="num"><?= $value ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if(count($parts) > 1): ?>
                <tr class="total">
                    <td><?= $table['totalLabel'] ?></td>
                    <td class="num plain"><?= implode(' + ', array_map($amount, $parts)) ?></td>
                    <td class="num"><?= $money($table['total']) ?></td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endforeach; ?>
