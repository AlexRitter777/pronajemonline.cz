<?php
require __DIR__ . '/partials/formatters.php';

$periodLabel = 'Doba trvání smlouvy';
$periodValue = $period($input->contractStartDate, $input->contractFinishDate);
$periodNote = '';
$facts = ['Důvod ukončení nájmu' => $input->rentFinishReason];
$note = '';
$terms = [['', 'Složená kauce', $input->deposit]];
if ($result->additions) {
    $terms[] = ['+', 'Přeplatky', $result->additions];
}
$terms[] = ['−', 'Nedoplatky a škody', $result->deductions];
$deposit = $input->deposit;

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/result.php';
require __DIR__ . '/partials/items.php';
require __DIR__ . '/partials/issued-at.php';
