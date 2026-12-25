<?php

declare(strict_types=1);

namespace app\DTO\Concerns;

/**
 * Settlement items (deposit and summary settlements) are five arrays sharing the same indexes.
 * Both methods return them as named constructor arguments, exactly one value per item in each array.
 */
trait ParsesSettlementItems
{
    use CastsScalars;

    private static function itemsFromArray(array $data): array
    {
        return self::alignItems(
            $data['depositItems'] ?? [],
            $data['depositItemsPrice'] ?? [],
            $data['itemsStartDate'] ?? [],
            $data['itemsFinishDate'] ?? [],
            $data['damageDesc'] ?? [],
        );
    }

    private static function itemsFromDatabase(array $data): array
    {
        return self::alignItems(
            self::explodeField($data['deposit_items'] ?? ''),
            self::explodeSparse($data['deposit_items_price'] ?? ''),
            self::explodeSparse($data['items_start_date'] ?? ''),
            self::explodeSparse($data['items_finish_date'] ?? ''),
            self::explodeSparse($data['damage_desc'] ?? ''),
        );
    }

    private static function alignItems(array $items, array $prices, array $startDates, array $finishDates, array $descriptions): array
    {
        $count = count($items);
        // Missing values become empty strings
        $align = static fn(array $values): array => array_slice(array_pad(array_values($values), $count, ''), 0, $count);

        return [
            'depositItems' => array_values($items),
            'depositItemsPrice' => self::toFloatArray($align($prices)),
            'itemsStartDate' => $align($startDates),
            'itemsFinishDate' => $align($finishDates),
            'damageDesc' => $align($descriptions),
        ];
    }
}
