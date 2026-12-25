<?php

namespace app\Support\Calculators;

use app\Enums\SettlementType;
use InvalidArgumentException;

final class CalculatorFactory
{

    public static function create(string $type) : Calculator
    {
        return match ($type) {
            SettlementType::SERVICES->value => new ServicesSettlementCalculator(),
            SettlementType::EASY_SERVICES->value => new SimpleServicesSettlementCalculator(),
            SettlementType::ELECTRO->value => new ElectricitySettlementCalculator(),
            SettlementType::DEPOSIT->value => new DepositSettlementCalculator(),
            SettlementType::TOTAL->value => new TotalSettlementCalculator(),
            SettlementType::UNIVERSAL->value => new UniversalSettlementCalculator(),
            default => throw new InvalidArgumentException('Unknown calculator type'),
        };

    }

}