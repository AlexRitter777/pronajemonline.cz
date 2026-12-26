<?php
/**
 * The result as an equation: zálohy − náklady = výsledek.
 * Expects $result, $input, $e, $money, $note and $terms (list of [sign, label, amount], the first sign is not shown).
 */
$state = $result->balance <=> 0.0;
$instruction = match (true) {
    $state > 0 => 'K vrácení nájemníkovi',
    $state === 0 => 'Bez doplatku',
    (bool) $input->accountNumber => 'K úhradě na účet <strong>' . $e($input->accountNumber) . '</strong>',
    default => 'K úhradě pronajímateli',
};
?>
<table class="equation <?= count($terms) > 2 ? 'equation-long' : '' ?>">
    <tr>
        <?php foreach($terms as $i => [$sign, $label, $value]): ?>
            <?php if($i > 0): ?>
                <td class="sign"><?= $sign ?></td>
            <?php endif; ?>
            <td class="term"><div class="label"><?= $label ?></div><div class="value"><?= $money($value) ?></div></td>
        <?php endforeach; ?>
        <td class="sign">=</td>
        <td class="balance <?= ['neg', 'zero', 'pos'][$state + 1] ?>">
            <div class="text"><?= $result->balanceText ?></div>
            <div class="value"><?= $money(abs($result->balance)) ?></div>
        </td>
    </tr>
</table>
<table class="equation-note">
    <tr>
        <td class="muted"><?= $e($note) ?></td>
        <td class="num"><?= $instruction ?></td>
    </tr>
</table>
