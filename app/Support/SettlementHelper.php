<?php

declare(strict_types=1);

namespace app\Support;

use app\DTO\Contracts\SettlementResult;
use app\DTO\SettlementDataResolver;
use app\Enums\SettlementType;
use app\Models\DepositSettlement;
use app\Models\ElectricitySettlement;
use app\Models\ServicesSettlement;
use app\Models\SimpleServicesSettlement;
use app\Models\TotalSettlement;
use app\Models\UniversalSettlement;
use app\Support\Calculators\CalculatorFactory;
use DateTimeInterface;
use wolfy\base\Model;

/** Finds and calculates a saved settlement for controllers. When nothing is found, redirects to the list. */
final class SettlementHelper
{
    /** Settlement type from the query string: ?type=services */
    public static function resolveType(): SettlementType
    {
        $type = SettlementType::tryFrom($_GET['type'] ?? '');

        if ($type === null) {
            flash('error', 'Neznámý typ vyúčtování.', 'error');
            redirect('/settlements');
        }

        return $type;
    }

    /** Database row of the user's settlement. */
    public static function find(SettlementType $type, int $settlementId, int $userId): array
    {
        $settlement = self::model($type)->getOneRecordAsArray((string) $settlementId, $userId);

        if ($settlement === null) {
            flash('error', 'Vyúčtování nebylo nalezeno.', 'error');
            redirect('/settlements');
        }

        return $settlement;
    }

    /** @param array $settlement database row from find() */
    public static function calculate(SettlementType $type, array $settlement): SettlementResult
    {
        $data = (new SettlementDataResolver())->fromDatabase($type, $settlement);

        return CalculatorFactory::create($type->value)->calculate($data);
    }

    /**
     * Values for the settlement form, dates in the format of date inputs.
     *
     * @param array $settlement database row from find()
     */
    public static function formData(SettlementType $type, array $settlement): array
    {
        $data = (new SettlementDataResolver())->fromDatabase($type, $settlement)->toArray();

        return array_map(
            static fn(mixed $value): mixed => $value instanceof DateTimeInterface ? $value->format('Y-m-d') : $value,
            $data
        );
    }

    private static function model(SettlementType $type): Model
    {
        return match ($type) {
            SettlementType::SERVICES => new ServicesSettlement(),
            SettlementType::EASY_SERVICES => new SimpleServicesSettlement(),
            SettlementType::ELECTRO => new ElectricitySettlement(),
            SettlementType::UNIVERSAL => new UniversalSettlement(),
            SettlementType::DEPOSIT => new DepositSettlement(),
            SettlementType::TOTAL => new TotalSettlement(),
        };
    }
}
