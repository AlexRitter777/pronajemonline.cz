<?php
$supplier = ['Dodavatel média/služby', $input->universalSupplierName];
$meter = [$result->medium, $input->meterNumberUniversal, $input->initialValueUniversal, $input->endValueUniversal];
$unit = $result->unit;
$prices = [
    'month' => ["{$result->medium} dle měsíční sazby", $input->universalPriceMonth],
    'unit' => ["{$result->medium} dle spotřeby", $input->universalPriceOne],
    'add' => [$input->universalPriceAddDesc, $input->universalPriceAdd],
];

require __DIR__ . '/partials/single-meter.php';
