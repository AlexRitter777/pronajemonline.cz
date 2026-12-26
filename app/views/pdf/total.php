<?php
require __DIR__ . '/partials/formatters.php';

$periodLabel = $periodValue = $periodNote = $note = '';
$facts = [];
$terms = [
    ['', 'Přeplatky', $result->additions],
    ['−', 'Nedoplatky a škody', $result->deductions],
];

require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/result.php';
require __DIR__ . '/partials/items.php';
require __DIR__ . '/partials/issued-at.php';
