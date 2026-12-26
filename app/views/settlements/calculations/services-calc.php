<?php
$e = static fn(?string $value): string => htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="sheet">

    <!-- action bar: what used to be the full-width paper toolbar -->
    <div class="actions">
        <div class="settlement-title">
            Vyúčtování služeb
            <small>
                <?= $e($result->input->propertyAddress) ;?>
                —
                <?= $e($result->input->tenantName) ;?>
            </small>
        </div>
        <a class="btn" href="/settlements">Seznam</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/edit?type=<?= $settlementType->value ?>">Upravit</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/copy?type=<?= $settlementType->value ?>"><i class="fa-regular fa-copy"></i> Kopírovat</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/pdf?type=<?= $settlementType->value ?>&amp;download=1">PDF</a>
        <a class="btn btn-primary" href="/settlements/<?= $settlementId ?>/pdf?type=<?= $settlementType->value ?>" target="_blank">Tisk</a>
    </div>

    <!-- result hero: the thing the landlord actually opens this for -->
    <div class="summary">
        <div>
            <div class="period-label">Období vyúčtování</div>
            <div class="period">
                <?= $result->input->rentStartDate->format('d.m.Y') ;?>
                –
                <?= $result->input->rentFinishDate->format('d.m.Y') ;?>
                <span class="months">
                    <?= $result->rentMonths ;?> měs
                </span>
            </div>
            <div class="meta-row">
                <span>Období správce</span>
                <b>
                    <?= $result->input->calcStartDate->format('d.m.Y') ;?>–<?= $result->input->calcFinishDate->format('d.m.Y') ;?>
                    (<?= number($result->calcMonths) ;?> měs)
                </b>
            </div>
            <div class="meta-row">
                <span>Náklady celkem</span>
                <b><?= number($result->allCostsCorrectionTotal['commonCosts']) ;?> Kč</b>
            </div>
            <div class="meta-row">
                <span>Zálohy uhrazeno</span>
                <b><?= number($result->input->advancedPayments) ;?> Kč</b>
            </div>
        </div>
        <?php
            $isNegative = $result->balance < 0;
            $correctionLabels = [
                'services' => 'Náklady na služby',
                'hotWater' => 'Teplá užitková voda (TUV)',
                'heating' => 'Ústřední topení (ÚT)',
                'coldWater' => 'Studená užitková voda (SUV)',
            ];
        ?>
        <div
            class="result <?= $isNegative? 'is-neg' : 'is-pos' ;?>"
        >
            <div class="result-label">Výsledek vyúčtování</div>
            <div class="amount"><?= number($result->balance) ;?> Kč</div>
            <span class="badge">
                <?= $result->balanceText ;?>
            </span>
            <?php if($isNegative):?>
                <div class="paid">
                    K úhradě na účet  <?= $e($result->input->accountNumber) ;?>
                </div>
            <?php endif;?>
        </div>
    </div>

    <!-- parties + property, readonly like an order's customer panel -->
    <div class="card">
        <h3>Strany a nemovitost</h3>
        <div class="body data-grid">
            <div class="field">
                <label>Pronajímatel</label>
                <div class="val strong">
                    <?= $e($result->input->landlordName) ;?>
                </div>
                <div class="val muted">
                    <?= $e($result->input->landlordAddress) ;?>
                </div>
            </div>
            <div class="field">
                <label>Nájemník</label>
                <div class="val strong">
                    <?= $e($result->input->tenantName) ;?>
                </div>
                <div class="val muted">
                    <?= $e($result->input->tenantAddress) ;?>
                </div>
            </div>
            <div class="field">
                <label>Adresa nemovitosti</label>
                <div class="val">
                    <?= $e($result->input->propertyAddress) ;?>
                </div>
            </div>
            <div class="field">
                <label>Druh nemovitosti</label>
                <div class="val">
                    <?= $e($result->input->propertyType) ;?>
                </div>
            </div>
            <div class="field">
                <label>Správce domu</label>
                <div class="val">
                    <?= $e($result->input->adminName ?: '-') ;?>
                </div>
            </div>
            <div class="field">
                <?php if($isNegative && $result->input->accountNumber): ?>
                    <label>Účet pro úhradu</label>
                    <div class="val">
                        <?= $e($result->input->accountNumber) ;?>
                    </div>
                <?php endif;?>
            </div>
        </div>
    </div>

    <!-- meter readings: source data, shown as a clean table not a paper block -->
    <div class="card">
        <h3>Odečty měřidel</h3>
        <div class="body" style="padding:0;">
            <table>
                <thead>
                <tr>
                    <th>Médium</th>
                    <th>Výrobní číslo</th>
                    <th class="num">Počáteční</th>
                    <th class="num">Konečný</th>
                    <th class="num">Rozdíl</th>
                    <th class="num">Koef.</th>
                    <th class="num">Pro výpočet</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($result->input->appMeters as $index => $meter): ?>
                    <tr>
                        <td class="meter-name">
                            <?= $e($meter) ;?>
                        </td>
                        <td class="muted">
                            <?= $e($result->input->meterNumber[$index]) ;?>
                        </td>
                        <td class="num">
                            <?= number($result->input->initialValue[$index]) ;?>
                        </td>
                        <td class="num">
                            <?= number($result->input->endValue[$index]) ;?>
                        </td>
                        <td class="num">
                            <?= number($result->diffMetersValues['noCoeff'][$index]) ;?>
                        </td>
                        <td class="num">
                            <?= $result->diffMetersValues['coeffView'][$index] ;?>
                        </td>
                        <td class="num">
                            <?= number($result->diffMetersValues['final'][$index]) ;?>
                        </td>
                    </tr>
                <?php endforeach ;?>
                </tbody>
            </table>

            <div class="subtotals">
                <div class="subtotals-title">Souhrnné odečty</div>
                <table>
                    <tbody>
                    <tr>
                        <td class="meter-name">
                           <?= App\Enums\MeterType::HOT_WATER->extendedUtilityName() ?>
                        </td>
                        <td class="num">
                            <?= number($result->hotWaterSum) ;?>
                        </td>
                        <td class="unit muted">m³</td>
                    </tr>
                    <tr>
                        <td class="meter-name">
                            <?= App\Enums\MeterType::COLD_WATER->extendedUtilityName() ?>
                        </td>
                        <td class="num">
                            <?= number($result->coldWaterSum) ;?>
                        </td>
                        <td class="unit muted">m³</td>
                    </tr>
                    <tr>
                        <td class="meter-name">
                            <?= App\Enums\MeterType::HEATING->extendedUtilityName() ?>
                        </td>
                        <td class="num">
                            <?= number($result->heatingSum) ;?>
                        </td>
                        <td class="unit muted">jedn.</td>
                    </tr>
                    </tbody>
                </table>
                <?php if($result->input->originMeterStart || $result->input->originMeterEnd): ?>
                    <div class="meta-row">
                        <span>Zdroj počátečních stavů</span>
                        <b><?= htmlspecialchars($result->input->originMeterStart ?: '—', ENT_QUOTES, 'UTF-8') ;?></b>
                    </div>
                    <div class="meta-row">
                        <span>Zdroj konečných stavů</span>
                        <b><?= htmlspecialchars($result->input->originMeterEnd ?: '—', ENT_QUOTES, 'UTF-8') ;?></b>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- categories as order line items, detail collapsed -->
    <div class="card">
        <h3>Rozúčtování nákladů</h3>
        <div class="body" style="padding:0;">
            <div class="lines">
                <!--Expenses-->
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Náklady na služby</span>
                        <span class="per-month"><?= number($result->servicesCostTotal['costsPerPeriod']) ;?> Kč / měs</span>
                        <span class="total"><?= number($result->servicesCostRentTotal) ;?> Kč</span>
                    </summary>
                    <div class="line-detail">
                        <table>
                            <thead>
                                <tr>
                                    <th>Položka</th>
                                    <th class="num">Období správce<span class="th-sub"><?= number($result->calcMonths) ;?> měs</span></th>
                                    <th class="num">Za měsíc<span class="th-sub">1,00 měs</span></th>
                                    <th class="num">Období nájmu<span class="th-sub">  <?= number($result->rentMonths) ;?> měs</span></th>
                                </tr>
                            </thead>                            <tbody>
                                <?php foreach($result->input->pausalniNaklad as $index => $expense): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($expense, ENT_QUOTES, 'UTF-8') ;?></td>
                                        <td class="num">
                                            <?=number($result->input->servicesCost[$index]);?> Kč
                                        </td>
                                        <td class="num">
                                            <?=number($result->oneCostPerPeriod[$index]);?> Kč
                                        </td>
                                        <td class="num">
                                            <?=number($result->oneCostRent[$index]);?> Kč
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </details>

                <!--Hot water-->
                <?php if($result->input->constHotWaterPrice || $result->input->hotWaterPrice):?>
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Teplá užitková voda (TUV)</span>
                        <span class="per-month">
                            <?=number($result->hotWaterTotal['costsPerPeriod']);?> Kč / měs
                        </span>
                        <span class="total">
                            <?=number($result->hotWaterTotal['commonCosts']);?> Kč
                        </span>
                    </summary>
                    <div class="line-detail">
                        <table>
                            <tbody>
                                <?php if($result->input->constHotWaterPrice): ?>
                                <tr>
                                    <td>Základní složka</td>
                                    <td class="num muted">
                                        <?=number($result->input->constHotWaterPrice);?> Kč
                                        /
                                        <?= number($result->calcMonths) ;?> měs
                                        ×
                                        <?= number($result->rentMonths) ;?> měs
                                    </td>
                                    <td class="num">
                                        <?= number($result->hotWaterConstRentTotal) ;?> Kč
                                    </td>
                                </tr>
                                <?php endif; ?>
                                <?php if($result->input->hotWaterPrice): ?>
                                <tr>
                                    <td>Spotřební složka</td>
                                    <td class="num muted">
                                        <?= number($result->hotWaterSum) ;?> m³
                                        ×
                                        <?=number($result->input->hotWaterPrice);?> Kč
                                    </td>
                                    <td class="num">
                                        <?= number($result->hotWaterVarTotal) ;?> Kč
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
                <?php endif;?>

                <!--Cold water-->
                <?php if($result->input->coldWaterPrice || $result->input->coldForHotWaterPrice):?>
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Studená užitková voda (SUV)</span>
                        <span class="per-month">
                            <?= number($result->coldWaterTotal['costsPerPeriod']) ;?> Kč / měs
                        </span>
                        <span class="total">
                            <?= number($result->coldWaterTotal['commonCosts']) ;?> Kč
                        </span>
                    </summary>
                    <div class="line-detail">
                        <table>
                            <tbody>
                                <?php if($result->input->coldWaterPrice): ?>
                                <tr>
                                    <td>Spotřeba SUV</td>
                                    <td class="num muted">
                                        <?= number($result->coldWaterSum) ;?> m³
                                        ×
                                        <?=number($result->input->coldWaterPrice);?> Kč
                                    </td>
                                    <td class="num">
                                        <?= number($result->coldWaterVarTotal) ;?> Kč
                                    </td>
                                </tr>
                                <?php endif; ?>

                                <?php if($result->input->coldForHotWaterPrice):?>
                                    <tr>
                                        <td>SUV pro přípravu TUV</td>
                                        <td class="num muted">
                                            <?= number($result->hotWaterSum) ;?> m³
                                            ×
                                            <?= number($result->input->coldForHotWaterPrice) ;?> Kč
                                        </td>
                                        <td class="num">
                                            <?= number($result->coldForHotWaterVarTotal) ;?> Kč
                                        </td>
                                    </tr>
                                <?php endif;?>

                            </tbody>
                        </table>
                    </div>
                </details>
                <?php endif;?>

                <!--Heating-->
                <?php if($result->input->constHeatingPrice || $result->heatingPrice):?>
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Ústřední topení (ÚT)</span>
                        <span class="per-month"><?= number($result->heatingTotal['costsPerPeriod']) ;?> Kč / měs</span>
                        <span class="total"><?= number($result->heatingTotal['commonCosts']) ;?> Kč</span>
                    </summary>

                    <div class="line-detail">
                        <table>
                            <tbody>
                            <?php if($result->input->constHeatingPrice): ?>
                            <tr>
                                <td>Základní složka</td>
                                <td class="num muted">
                                    <?= number($result->input->constHeatingPrice) ;?> Kč
                                    / <?= number($result->calcMonths) ;?> měs
                                    × <?= number($result->rentMonths) ;?> měs
                                </td>
                                <td class="num"><?= number($result->heatingConstRentTotal) ;?> Kč</td>
                            </tr>
                            <?php endif; ?>
                            <?php if($result->heatingPrice): ?>
                            <tr>
                                <td>
                                    Spotřební složka
                                    <?php if(!$result->input->heatingPrice && $result->input->changedHeatingCosts && $result->input->heatingYearSum): ?>
                                        <span class="tag-adj">upravená cena</span>
                                    <?php endif; ?>
                                </td>
                                <td class="num muted">
                                    <?= number($result->heatingSum) ;?> jedn.
                                    × <span class="price-adj"><?= number($result->heatingPrice) ;?> Kč</span>
                                    <?php if(!$result->input->heatingPrice && $result->input->changedHeatingCosts && $result->input->heatingYearSum): ?>
                                        <span class="price-src">
                                            (<?= number($result->input->changedHeatingCosts) ;?> / <?= number($result->input->heatingYearSum) ;?>)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="num"><?= number($result->heatingVarTotal) ;?> Kč</td>
                            </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
                <?php endif;?>

            </div>

            <!--Total-->
            <div class="grand">
                <span class="label">Celkové náklady</span>
                <span class="pm">
                    <?= number($result->allCostsTotal['costsPerPeriod']) ;?> Kč / měs
                </span>
                <span class="total">
                    <?= number($result->allCostsTotal['commonCosts']) ;?> Kč
                </span>
            </div>
            <?php if($result->hasPriceCorrection): ?>
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Korekce</span>
                        <span class="per-month"><?= number($result->priceCorrectionTotal['costsPerPeriod']) ;?> Kč / měs</span>
                        <span class="total"><?= number($result->priceCorrectionTotal['commonCosts']) ;?> Kč</span>
                    </summary>
                    <div class="line-detail">
                        <table>
                            <thead>
                            <tr>
                                <th>Položka</th>
                                <th class="num">Před korekcí</th>
                                <th class="num">Korekce</th>
                                <th class="num">Částka korekce</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach($result->priceCorrectionRows as $correction): ?>
                                <tr>
                                    <td><?= $correctionLabels[$correction['key']] ;?></td>
                                    <td class="num"><?= number($correction['before']) ;?> Kč</td>
                                    <td class="num"><?= number($correction['percent']) ;?> %</td>
                                    <td class="num"><?= number($correction['correction']) ;?> Kč</td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </details>
                <div class="grand">
                    <span class="label">Celkem po korekci</span>
                    <span class="pm"><?= number($result->allCostsCorrectionTotal['costsPerPeriod']) ;?> Kč / měs</span>
                    <span class="total"><?= number($result->allCostsCorrectionTotal['commonCosts']) ;?> Kč</span>
                </div>
            <?php endif; ?>
            <div class="settle">
                <div class="settle-row">
                    <span class="label">Zálohy uhrazeno</span>
                    <span class="total">− <?= number($result->input->advancedPayments) ;?> Kč</span>
                </div>
                <?php if($result->input->advancedPaymentsDesc): ?>
                    <div class="settle-row">
                        <span class="label"><?= htmlspecialchars($result->input->advancedPaymentsDesc, ENT_QUOTES, 'UTF-8') ;?></span>
                    </div>
                <?php endif; ?>
                <div class="settle-row settle-result <?= $isNegative ? 'is-neg' : 'is-pos' ;?>">
                    <span class="label">Výsledek vyúčtování <span class="badge"><?= $result->balanceText ;?></span></span>
                    <span class="total"><?= number($result->balance) ;?> Kč</span>
                </div>
            </div>
        </div>
    </div>

</div>
