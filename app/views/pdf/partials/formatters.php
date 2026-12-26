<?php
/** Formatters shared by the PDF views. */
$e = static fn(?string $value): string => htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
$date = static fn(DateTimeImmutable $value): string => $value->format('d.m.Y');
$period = static fn(DateTimeImmutable $from, DateTimeImmutable $to): string => $date($from) . ' – ' . $date($to);
$amount = static fn(float $value): string => str_replace('-', '−', number($value));
$money = static fn(float $value): string => $amount($value) . ' Kč';
$signed = static fn(float $value): string => ($value < 0 ? '− ' : '+ ') . number(abs($value)) . ' Kč';
// Unit prices and readings may need more than two decimals (6,4567 Kč / kWh)
$precise = static fn(float $value): string => str_replace('-', '−', preg_replace('/(,\d{2}\d*?)0+$/', '$1', number_format($value, 4, ',', ' ')));
