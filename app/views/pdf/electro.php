<?php
$supplier = ['Dodavatel elektřiny', $input->supplierName];
$meter = ['Elektřina', $input->meterNumberOne, $input->initialValueOne, $input->endValueOne];
$unit = 'kWh';
$prices = [
    'month' => ['Elektřina dle měsíční sazby', $input->electroPriceMonth],
    'unit' => ['Elektřina dle kWh', $input->electroPriceKWh],
    'add' => [$input->electroPriceAddDesc, $input->electroPriceAdd],
];

require __DIR__ . '/partials/single-meter.php';
