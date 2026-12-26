<?php
$input = $result->input;
$isNegative = $result->balance < 0;
$e = static fn(?string $value): string => htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="sheet">

    <div class="actions">
        <div class="settlement-title">
            Zjednodušené vyúčtování služeb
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
                Rok <?= $input->rentYearDate ?>
                <span class="months">12 měs</span>
            </div>
            <div class="meta-row">
                <span>Náklady celkem</span>
                <b><?= number($result->servicesCostTotal['commonCosts']) ?> Kč</b>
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
                <label>Správce domu</label>
                <div class="val"><?= $e($input->adminName ?: '-') ?></div>
            </div>
            <?php if($isNegative && $input->accountNumber): ?>
                <div class="field">
                    <label>Účet pro úhradu</label>
                    <div class="val"><?= $e($input->accountNumber) ?></div>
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
                    <th class="num">Za rok</th>
                    <th class="num">Za měsíc</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($input->pausalniNaklad as $index => $expense): ?>
                    <tr>
                        <td><?= $e($expense) ?></td>
                        <td class="num"><?= number($input->servicesCost[$index]) ?> Kč</td>
                        <td class="num"><?= number($result->oneCostPerPeriod[$index]) ?> Kč</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="grand">
                <span class="label">Celkové náklady</span>
                <span class="pm"><?= number($result->servicesCostTotal['costsPerPeriod']) ?> Kč / měs</span>
                <span class="total"><?= number($result->servicesCostTotal['commonCosts']) ?> Kč</span>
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
