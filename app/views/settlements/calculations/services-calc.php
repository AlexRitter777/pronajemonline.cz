
<style>
/* ---- tokens lifted from the app's style.css so this drops into the existing look ---- */
:root{
    /*--font-main:'Inter',system-ui,sans-serif;*/
    --color-accent:#1a1c23;
    --color-accent-hover:#5850ec;
    --content-border:#e2e8f0;
    --table-header-bg:#f6f8fb;
    --table-header-text:#475569;
    --table-border:#e2e8f0;
    --table-row-hover:#f5f7fa;
    --text:#252f3f;
    --muted:#64748b;
    --btn-bg:#f3f4f6;
    --btn-bg-hover:#e9edf5;
    --btn-fg:#1f3b75;
    --card-bg:#fcfcfd;
    --card-border:#e5e7eb;
    --body-bg:#fcfcfd;
    --pos:#15803d;          /* přeplatek green */
    --pos-bg:#f0fdf4;
    --pos-border:#bbf7d0;
    --neg:#b91c1c;          /* nedoplatek red  */
    --neg-bg:#fef2f2;
    --neg-border:#fecaca;
}
*,*::before,*::after{box-sizing:border-box;}
body{
    margin:0;background:var(--body-bg);color:var(--text);
    font-family:var(--font-main);font-size:13px;-webkit-font-smoothing:antialiased;
}

/* the page lives inside .center-content in the real app; emulate that column here */
.sheet{max-width:860px;margin:0 auto;padding:10px 0 30px;}

/* ---- action bar (replaces the old full-width top menu) ---- */
.actions{
    display:flex;align-items:center;gap:8px;flex-wrap:wrap;
    padding-bottom:18px;margin-bottom:20px;border-bottom:1px solid var(--content-border);
}
.actions .settlement-title{font-weight:600;color:var(--color-accent);font-size:1.4rem;margin-right:auto;text-align: left;}
.actions .settlement-title small{display:block;font-weight:400;color:var(--muted);font-size:.9rem;margin-top:2px;}
.btn{
    display:inline-flex;align-items:center;gap:6px;height:32px;padding:0 12px;
    font-size:.9rem;font-weight:500;color:var(--btn-fg);background:var(--btn-bg);
    border:1px solid var(--table-border);border-radius:6px;text-decoration:none;cursor:pointer;
    transition:background .18s ease,box-shadow .18s ease;
}
.btn:hover{background:var(--btn-bg-hover);box-shadow:0 1px 2px rgba(0,0,0,.06) inset;}
.btn-primary{color:#fff;background:var(--color-accent-hover);border-color:var(--color-accent-hover);}
    .btn-primary:hover{background:#4840d4;}

        /* ---- result summary (the "order status" hero) ---- */
        .summary{
            display:grid;grid-template-columns:1.3fr 1fr;gap:1px;
    background:var(--card-border);border:1px solid var(--card-border);border-radius:10px;overflow:hidden;
    margin-bottom:22px;
}
.summary>div{background:var(--card-bg);padding:18px 20px; text-align: left}
.summary .period-label{color:var(--muted);font-size:.9rem;margin-bottom:6px;}
.summary .period{font-weight:600;color:var(--color-accent);font-size:1.05rem;}
.summary .period .months{color:var(--muted);font-weight:400;margin-left:6px;}
.summary .meta-row{display:flex;justify-content:space-between;margin-top:12px;color:var(--muted);}
.summary .meta-row b{color:var(--text);font-weight:600;}

.result{display:flex;flex-direction:column;justify-content:center;}
.result .result-label{color:var(--muted);font-size:.9rem;margin-bottom:4px;}
.result .amount{font-size:2rem;font-weight:700;line-height:1.1;letter-spacing:-.01em;}
.result .badge{
            align-self:flex-start;margin-top:8px;padding:3px 10px;border-radius:999px;
    font-size:.78rem;font-weight:600;
}
.result.is-neg .amount{color:var(--neg);}
.result.is-neg .badge{background:var(--neg-bg);color:var(--neg);border:1px solid var(--neg-border);}
.result.is-pos .amount{color:var(--pos);}
.result.is-pos .badge{background:var(--pos-bg);color:var(--pos);border:1px solid var(--pos-border);}
.result .paid{color:var(--muted);font-size:.8rem;margin-top:10px;}

/* ---- card ---- */
.card{
            background:var(--card-bg);border:1px solid var(--card-border);border-radius:10px;
    margin-bottom:18px;overflow:hidden;
}
.card>h3{
            margin:0;padding:12px 18px;font-size:.9rem;font-weight:600;color:var(--table-header-text);
    letter-spacing:.03em;text-transform:uppercase;background:var(--table-header-bg);
    border-bottom:1px solid var(--table-border);text-align:left;
}
.card .body{padding:16px 18px;}

/* readonly data grid (parties / property) — like an eshop order's customer block */
.data-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px 28px;}
.field label{display:block;color:var(--muted);font-size:.76rem;margin-bottom:3px;}
.field .val{font-weight:500;color:var(--text);line-height:1.45;}
.field .val.strong{font-weight:600;}
.field{text-align:left;}

/* tables share the app's account-table look */
table{width:100%;border-collapse:collapse;}
th{
            background:var(--table-header-bg);color:var(--table-header-text);font-weight:600;
    text-align:left;padding:9px 12px;border-bottom:1px solid var(--table-border);font-size:.74rem;
    text-transform:uppercase;letter-spacing:.02em;white-space:nowrap;
}
td{padding:9px 12px;border-bottom:1px solid #f1f5f9;color:var(--table-text,#252f3f); text-align:left;}
tr:last-child td{border-bottom:none;}
.num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap;}
.meter-name{font-weight:500;}
.muted{color:var(--muted);}

/* summary readings under the meter table — shown when a medium has >1 meter */
.subtotals{padding:14px 18px 16px;border-top:1px solid var(--table-border);background:var(--table-header-bg);}
.subtotals-title{
    font-size:.9rem;font-weight:600;color:var(--table-header-text);
    text-transform:uppercase;letter-spacing:.02em;margin-bottom:8px;
    text-align:left;
}
.subtotals table{max-width:420px;}
.subtotals td{padding:5px 0;border:none;}
.subtotals .num{width:90px;}
.subtotals .unit{width:48px;padding-left:10px;font-size:.82rem;}
.subtotals .meta-row{display:flex;justify-content:space-between;gap:20px;margin-top:8px;color:var(--muted);}
.subtotals .meta-row b{color:var(--text);font-weight:500;text-align:right;}


/* category rows = "order line items" with expandable detail */
.lines{border:none;}
.line{border-bottom:1px solid #f1f5f9;}
            .line:last-child{border-bottom:none;}
.line-head{
                    display:flex;align-items:center;gap:12px;width:100%;padding:12px 18px;
    background:none;border:none;cursor:pointer;text-align:left;font-family:inherit;font-size:13px;color:var(--text);
}
.line-head:hover{background:var(--table-row-hover);}
.line-head .chev{color:var(--muted);transition:transform .15s ease;font-size:.7rem;width:10px;}
.line[open] .chev{transform:rotate(90deg);}
.line-head .name{font-weight:600;}
.line-head .per-month{margin-left:auto;color:var(--muted);font-size:.82rem;}
.line-head .total{width:120px;text-align:right;font-weight:600;font-variant-numeric:tabular-nums;}
.line-detail{padding:2px 18px 14px 40px;}
.line-detail table{margin-top:4px;}
.line-detail td,.line-detail th{padding:6px 10px;font-size:.82rem;}
.line-detail th .th-sub{display:block;font-weight:400;font-size:.72rem;color:var(--muted);text-transform:none;letter-spacing:0;margin-top:1px;}

.line-detail .price-adj{color:var(--color-accent);font-weight:600;}
.line-detail .price-src{font-size:.72rem;color:var(--muted);}
.line-detail .tag-adj{
    display:inline-block;margin-left:6px;padding:1px 6px;border-radius:999px;
    background:var(--table-header-bg);border:1px solid var(--table-border);
    font-size:.68rem;font-weight:500;color:var(--muted);
}

/* grand total */
.grand{
                    display:flex;align-items:center;padding:14px 18px;background:var(--table-header-bg);
    border-top:1px solid var(--table-border);
}
.grand .label{font-weight:600;color:var(--color-accent);}
.grand .pm{margin-left:auto;color:var(--muted);font-size:.82rem;}
.grand .total{width:120px;text-align:right;font-weight:700;font-size:1.05rem;font-variant-numeric:tabular-nums;}

/* settlement close-out: costs → zálohy → výsledek, under the grand total */
.settle{border-top:1px solid var(--table-border);}
.settle-row{display:flex;align-items:center;padding:11px 18px;border-bottom:1px solid #f1f5f9;}
                .settle-row:last-child{border-bottom:none;}
.settle-row .label{color:var(--muted);font-weight:500;margin-right:auto;}
.settle-row .total{width:120px;text-align:right;font-variant-numeric:tabular-nums;font-weight:600;}
.settle-result{background:var(--table-header-bg);}
.settle-result .label{color:var(--color-accent);font-weight:600;}
.settle-result .total{font-size:1.05rem;font-weight:700;}
.settle-result.is-neg .total{color:var(--neg);}
.settle-result.is-pos .total{color:var(--pos);}
.settle-result .badge{
                        margin-left:8px;padding:2px 9px;border-radius:999px;font-size:.72rem;font-weight:600;vertical-align:middle;
}
.settle-result.is-neg .badge{background:var(--neg-bg);color:var(--neg);border:1px solid var(--neg-border);}
.settle-result.is-pos .badge{background:var(--pos-bg);color:var(--pos);border:1px solid var(--pos-border);}

details>summary{list-style:none;}
details>summary::-webkit-details-marker{display:none;}

@media(max-width:680px){
                        .summary{grid-template-columns:1fr;}
    .data-grid{grid-template-columns:1fr;}
    .line-head .per-month{display:none;}
    .actions .settlement-title{width:100%;margin-bottom:6px;}
}
</style>

<div class="sheet">

    <!-- action bar: what used to be the full-width paper toolbar -->
    <div class="actions">
        <div class="settlement-title">
            Vyúčtování služeb
            <small>
                <?= $result->input->propertyAddress;?>
                —
                <?= $result->input->tenantName;?>
            </small>
        </div>
        <a class="btn" href="/settlements">Seznam</a>
        <a class="btn" href="#">Upravit</a>
        <a class="btn" href="#">PDF</a>
        <a class="btn btn-primary" href="#">Tisk</a>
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
            $priceCorrectionRows = array_values(array_filter([
                [
                    'label' => 'Náklady na služby',
                    'before' => $result->servicesCostRentTotal,
                    'percent' => $result->input->servicesCostCorrection,
                    'after' => $result->servicesCostRentCorrectionTotal['commonCosts'],
                ],
                [
                    'label' => 'Teplá užitková voda (TUV)',
                    'before' => $result->hotWaterTotal['commonCosts'],
                    'percent' => $result->input->hotWaterCorrection,
                    'after' => $result->hotWaterCorrectionTotal['commonCosts'],
                ],
                [
                    'label' => 'Ústřední topení (ÚT)',
                    'before' => $result->heatingTotal['commonCosts'],
                    'percent' => $result->input->heatingCorrection,
                    'after' => $result->heatingCorrectionTotal['commonCosts'],
                ],
                [
                    'label' => 'Studená užitková voda (SUV)',
                    'before' => $result->coldWaterTotal['commonCosts'],
                    'percent' => $result->input->coldWaterCorrection,
                    'after' => $result->coldWaterCorrectionTotal['commonCosts'],
                ],
            ], static fn(array $row): bool => $row['percent'] != 0.0));
            $hasPriceCorrection = $priceCorrectionRows !== [];

            $costsBeforeCorrection = $result->servicesCostRentTotal
                + $result->hotWaterTotal['commonCosts']
                + $result->heatingTotal['commonCosts']
                + $result->coldWaterTotal['commonCosts'];
            $priceCorrection = $result->allCostsCorrectionTotal['commonCosts'] - $costsBeforeCorrection;
            $costsBeforeCorrectionPerMonth = $result->rentMonths > 0
                ? round($costsBeforeCorrection / $result->rentMonths, 2)
                : 0.0;
            $priceCorrectionPerMonth = $result->rentMonths > 0
                ? round($priceCorrection / $result->rentMonths, 2)
                : 0.0;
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
                    K úhradě na účet  <?= $result->input->accountNumber ;?>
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
                    <?= $result->input->landlordName ;?>
                </div>
                <div class="val muted">
                    <?= $result->input->landlordAddress ;?>
                </div>
            </div>
            <div class="field">
                <label>Nájemník</label>
                <div class="val strong">
                    <?= $result->input->tenantName ;?>
                </div>
                <div class="val muted">
                    <?= $result->input->tenantAddress ;?>
                </div>
            </div>
            <div class="field">
                <label>Adresa nemovitosti</label>
                <div class="val">
                    <?= $result->input->propertyAddress ;?>
                </div>
            </div>
            <div class="field">
                <label>Druh nemovitosti</label>
                <div class="val">
                    <?= $result->input->propertyType ;?>
                </div>
            </div>
            <div class="field">
                <label>Správce domu</label>
                <div class="val">
                    <?= $result->input->adminName ?? '-' ;?>
                </div>
            </div>
            <div class="field">
                <?php if($isNegative && $result->input->accountNumber): ?>
                    <label>Účet pro úhradu</label>
                    <div class="val">
                        <?= $result->input->accountNumber ;?>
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
                            <?= $meter ;?>
                        </td>
                        <td class="muted">
                            <?= $result->input->meterNumber[$index] ;?>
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
                    <?= number($hasPriceCorrection ? $costsBeforeCorrectionPerMonth : $result->allCostsCorrectionTotal['costsPerPeriod']) ;?> Kč / měs
                </span>
                <span class="total">
                    <?= number($hasPriceCorrection ? $costsBeforeCorrection : $result->allCostsCorrectionTotal['commonCosts']) ;?> Kč
                </span>
            </div>
            <?php if($hasPriceCorrection): ?>
                <details class="line">
                    <summary class="line-head">
                        <span class="chev">▶</span>
                        <span class="name">Korekce</span>
                        <span class="per-month"><?= number($priceCorrectionPerMonth) ;?> Kč / měs</span>
                        <span class="total"><?= number($priceCorrection) ;?> Kč</span>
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
                            <?php foreach($priceCorrectionRows as $correction): ?>
                                <tr>
                                    <td><?= $correction['label'] ;?></td>
                                    <td class="num"><?= number($correction['before']) ;?> Kč</td>
                                    <td class="num"><?= number($correction['percent']) ;?> %</td>
                                    <td class="num"><?= number($correction['after'] - $correction['before']) ;?> Kč</td>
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
