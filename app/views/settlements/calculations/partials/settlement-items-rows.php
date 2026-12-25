<?php /** Item rows of deposit and summary settlements. Expects $input, $result, $e and $date. */ ?>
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
