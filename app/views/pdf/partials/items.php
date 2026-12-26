<?php
/**
 * Items of deposit and summary settlements.
 * Expects $input, $result, $e, $date, $period, $money, $signed and optionally $deposit (shown as the first item).
 */
?>
<h2>Položky vyúčtování</h2>
<table class="data">
    <thead>
    <tr>
        <th style="width: 46%">Položka</th>
        <th style="width: 32%">Období / popis</th>
        <th class="num" style="width: 22%">Částka</th>
    </tr>
    </thead>
    <tbody>
    <?php if(isset($deposit)): ?>
        <tr>
            <td>Složená kauce</td>
            <td>—</td>
            <td class="num"><?= $signed($deposit) ?></td>
        </tr>
    <?php endif; ?>
    <?php foreach($input->depositItems as $i => $item): ?>
        <?php
        $details = $input->itemsStartDate[$i] && $input->itemsFinishDate[$i]
            ? $period(new DateTimeImmutable($input->itemsStartDate[$i]), new DateTimeImmutable($input->itemsFinishDate[$i]))
            : $input->damageDesc[$i];
        ?>
        <tr>
            <td><?= $e($item) ?></td>
            <td><?= $e($details ?: '—') ?></td>
            <td class="num"><?= $signed($result->itemAmounts[$i]) ?></td>
        </tr>
    <?php endforeach; ?>
    <tr class="total">
        <td><?= $result->balanceText ?></td>
        <td></td>
        <td class="num"><?= $result->balance < 0 ? $signed($result->balance) : $money($result->balance) ?></td>
    </tr>
    </tbody>
</table>
