<?php
$input = $result->input;
$isNegative = $result->balance < 0;
$period = $input->rentStartDate->format('d.m.Y') . ' – ' . $input->rentFinishDate->format('d.m.Y');
// Unit prices and readings may need more than two decimals (6,4567 Kč)
$precise = static fn(float $value): string => preg_replace('/(,\d{2}\d*?)0+$/', '$1', number_format($value, 4, ',', ' '));
$e = static fn(?string $value): string => htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="sheet">

    <div class="actions">
        <div class="settlement-title">
            <?= $e($input->universalCalcType ?: 'Univerzální vyúčtování') ?>
            <small><?= $e($input->propertyAddress) ?> — <?= $e($input->tenantName) ?></small>
        </div>
        <a class="btn" href="/settlements?type=<?= $settlementType->value ?>">Seznam</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/edit?type=<?= $settlementType->value ?>">Upravit</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/copy?type=<?= $settlementType->value ?>"><i class="fa-regular fa-copy"></i> Kopírovat</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/pdf?type=<?= $settlementType->value ?>&amp;download=1">PDF</a>
        <a class="btn btn-primary" href="/settlements/<?= $settlementId ?>/pdf?type=<?= $settlementType->value ?>" target="_blank">Tisk</a>
    </div>

    <!-- result hero -->
    <div class="summary">
        <div>
            <div class="period-label">Období vyúčtování</div>
            <div class="period">
                <?= $period ?>
                <span class="months"><?= number($result->rentMonths) ?> měs</span>
            </div>
            <div class="meta-row">
                <span>Náklady celkem</span>
                <b><?= number($result->allCostsTotal['commonCosts']) ?> Kč</b>
            </div>
            <div class="meta-row">
                <span>Zálohy uhrazeno</span>
                <b><?= number($input->advancedPayments) ?> Kč</b>
            </div>
        </div>
        <div class="result <?= $isNegative ? 'is-neg' : 'is-pos' ?>">
            <div class="result-label">Výsledek vyúčtování</div>
            <div class="amount"><?= number($result->balance) ?> Kč</div>
            <span class="badge"><?= $result->balanceText ?></span>
            <?php if($isNegative && $input->accountNumber): ?>
                <div class="paid">K úhradě na účet <?= $e($input->accountNumber) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- parties + property -->
    <div class="card">
        <h3>Strany a nemovitost</h3>
        <div class="body data-grid">
            <div class="field">
                <label>Pronajímatel</label>
                <div class="val strong"><?= $e($input->landlordName) ?></div>
                <div class="val muted"><?= $e($input->landlordAddress) ?></div>
            </div>
            <div class="field">
                <label>Nájemník</label>
                <div class="val strong"><?= $e($input->tenantName) ?></div>
                <div class="val muted"><?= $e($input->tenantAddress) ?></div>
            </div>
            <div class="field">
                <label>Adresa nemovitosti</label>
                <div class="val"><?= $e($input->propertyAddress) ?></div>
            </div>
            <div class="field">
                <label>Druh nemovitosti</label>
                <div class="val"><?= $e($input->propertyType) ?></div>
            </div>
            <div class="field">
                <label>Dodavatel média/služby</label>
                <div class="val"><?= $e($input->universalSupplierName ?: '-') ?></div>
            </div>
            <?php if($isNegative && $input->accountNumber): ?>
                <div class="field">
                    <label>Účet pro úhradu</label>
                    <div class="val"><?= $e($input->accountNumber) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- meter readings -->
    <div class="card">
        <h3>Odečty měřidla</h3>
        <div class="body" style="padding:0;">
            <table>
                <thead>
                <tr>
                    <th>Médium</th>
                    <th>Výrobní číslo</th>
                    <th class="num">Počáteční</th>
                    <th class="num">Konečný</th>
                    <th class="num">Spotřeba</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="meter-name"><?= $result->medium ?></td>
                    <td class="muted"><?= $e($input->meterNumberUniversal) ?></td>
                    <td class="num"><?= $precise($input->initialValueUniversal) ?></td>
                    <td class="num"><?= $precise($input->endValueUniversal) ?></td>
                    <td class="num"><?= $precise($result->consumption) ?> <?= $result->unit ?></td>
                </tr>
                </tbody>
            </table>
            <?php if($input->originMeterStart || $input->originMeterEnd): ?>
                <div class="subtotals">
                    <div class="meta-row">
                        <span>Zdroj počátečního stavu</span>
                        <b><?= $e($input->originMeterStart ?: '—') ?></b>
                    </div>
                    <div class="meta-row">
                        <span>Zdroj konečného stavu</span>
                        <b><?= $e($input->originMeterEnd ?: '—') ?></b>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- expenses and settlement -->
    <div class="card">
        <h3>Rozúčtování nákladů</h3>
        <div class="body" style="padding:0;">
            <table>
                <thead>
                <tr>
                    <th>Položka</th>
                    <th class="num">Množství</th>
                    <th class="num">Jednotková cena</th>
                    <th class="num">Celkem</th>
                </tr>
                </thead>
                <tbody>
                <?php if($input->universalPriceMonth): ?>
                    <tr>
                        <td><?= $result->medium ?> dle měsíční sazby</td>
                        <td class="num"><?= number($result->rentMonths) ?> měs</td>
                        <td class="num"><?= $precise($input->universalPriceMonth) ?> Kč</td>
                        <td class="num"><?= number($result->monthlyTotal) ?> Kč</td>
                    </tr>
                <?php endif; ?>
                <?php if($input->universalPriceOne): ?>
                    <tr>
                        <td><?= $result->medium ?> dle spotřeby</td>
                        <td class="num"><?= $precise($result->consumption) ?> <?= $result->unit ?></td>
                        <td class="num"><?= $precise($input->universalPriceOne) ?> Kč</td>
                        <td class="num"><?= number($result->consumptionTotal) ?> Kč</td>
                    </tr>
                <?php endif; ?>
                <?php if($input->universalPriceAdd): ?>
                    <tr>
                        <td><?= $e($input->universalPriceAddDesc ?: 'Jiné náklady') ?></td>
                        <td class="num">—</td>
                        <td class="num">—</td>
                        <td class="num"><?= number($input->universalPriceAdd) ?> Kč</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="grand">
                <span class="label">Celkové náklady</span>
                <span class="pm"><?= number($result->allCostsTotal['costsPerPeriod']) ?> Kč / měs</span>
                <span class="total"><?= number($result->allCostsTotal['commonCosts']) ?> Kč</span>
            </div>

            <div class="settle">
                <div class="settle-row">
                    <span class="label">Zálohy uhrazeno</span>
                    <span class="total">− <?= number($input->advancedPayments) ?> Kč</span>
                </div>
                <?php if($input->advancedPaymentsDesc): ?>
                    <div class="settle-row">
                        <span class="label"><?= $e($input->advancedPaymentsDesc) ?></span>
                    </div>
                <?php endif; ?>
                <div class="settle-row settle-result <?= $isNegative ? 'is-neg' : 'is-pos' ?>">
                    <span class="label">Výsledek vyúčtování <span class="badge"><?= $result->balanceText ?></span></span>
                    <span class="total"><?= number($result->balance) ?> Kč</span>
                </div>
            </div>
        </div>
    </div>

</div>
