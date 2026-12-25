<?php
$input = $result->input;
$isNegative = $result->balance < 0;
$date = static fn(DateTimeImmutable $value): string => $value->format('d.m.Y');
$period = $date($input->contractStartDate) . ' – ' . $date($input->contractFinishDate);
$e = static fn(?string $value): string => htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
?>
<div class="sheet">

    <div class="actions">
        <div class="settlement-title">
            Vyúčtování kauce
            <small><?= $e($input->propertyAddress) ?> — <?= $e($input->tenantName) ?></small>
        </div>
        <a class="btn" href="/settlements?type=<?= $settlementType->value ?>">Seznam</a>
        <a class="btn" href="/settlements/<?= $settlementId ?>/edit?type=<?= $settlementType->value ?>">Upravit</a>
        <a class="btn" href="#">PDF</a>
        <a class="btn btn-primary" href="#">Tisk</a>
    </div>

    <!-- result hero -->
    <div class="summary">
        <div>
            <div class="period-label">Doba trvání smlouvy</div>
            <div class="period">
                <?= $period ?>
            </div>
            <div class="meta-row">
                <span>Složená kauce</span>
                <b><?= number($input->deposit) ?> Kč</b>
            </div>
            <?php if($result->additions): ?>
                <div class="meta-row">
                    <span>Přeplatky</span>
                    <b>+ <?= number($result->additions) ?> Kč</b>
                </div>
            <?php endif; ?>
            <div class="meta-row">
                <span>Nedoplatky a škody</span>
                <b>− <?= number($result->deductions) ?> Kč</b>
            </div>
        </div>
        <div class="result <?= $isNegative ? 'is-neg' : 'is-pos' ?>">
            <div class="result-label">Výsledek vyúčtování</div>
            <div class="amount"><?= number($result->balance) ?> Kč</div>
            <span class="badge"><?= $result->balanceText ?></span>
            <?php if($isNegative && $input->accountNumber): ?>
                <div class="paid">K úhradě na účet <?= $e($input->accountNumber) ?></div>
            <?php elseif($result->balance > 0): ?>
                <div class="paid">K vrácení nájemníkovi</div>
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
                <label>Důvod ukončení nájmu</label>
                <div class="val"><?= $e($input->rentFinishReason ?: '-') ?></div>
            </div>
            <?php if($isNegative && $input->accountNumber): ?>
                <div class="field">
                    <label>Účet pro úhradu</label>
                    <div class="val"><?= $e($input->accountNumber) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- items and settlement -->
    <div class="card">
        <h3>Položky vyúčtování</h3>
        <div class="body" style="padding:0;">
            <table>
                <thead>
                <tr>
                    <th>Položka</th>
                    <th>Období / popis</th>
                    <th class="num">Částka</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>Složená kauce</td>
                    <td class="muted">—</td>
                    <td class="num"><?= number($input->deposit) ?> Kč</td>
                </tr>
                <?php foreach($input->depositItems as $i => $item): ?>
                    <?php
                    $details = $input->itemsStartDate[$i] && $input->itemsFinishDate[$i]
                        ? $date(new DateTimeImmutable($input->itemsStartDate[$i])) . ' – ' . $date(new DateTimeImmutable($input->itemsFinishDate[$i]))
                        : $input->damageDesc[$i];
                    ?>
                    <tr>
                        <td><?= $e($item) ?></td>
                        <td class="muted"><?= $e($details ?: '—') ?></td>
                        <td class="num"><?= $result->itemAmounts[$i] < 0 ? '−' : '+' ?> <?= number(abs($result->itemAmounts[$i])) ?> Kč</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="settle">
                <div class="settle-row settle-result <?= $isNegative ? 'is-neg' : 'is-pos' ?>">
                    <span class="label">Výsledek vyúčtování <span class="badge"><?= $result->balanceText ?></span></span>
                    <span class="total"><?= number($result->balance) ?> Kč</span>
                </div>
            </div>
        </div>
    </div>

</div>
