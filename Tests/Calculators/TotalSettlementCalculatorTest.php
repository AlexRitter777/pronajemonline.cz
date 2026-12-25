<?php

declare(strict_types=1);

namespace Calculators;

use app\DTO\DepositSettlementData;
use app\DTO\TotalSettlementData;
use app\DTO\TotalSettlementResult;
use app\Support\Calculators\CalculatorFactory;
use app\Support\Calculators\TotalSettlementCalculator;
use PHPUnit\Framework\TestCase;

final class TotalSettlementCalculatorTest extends TestCase
{
    public function test_factory_creates_calculator_for_total(): void
    {
        $this->assertInstanceOf(TotalSettlementCalculator::class, CalculatorFactory::create('total'));
    }

    public function test_overpayment(): void
    {
        $result = $this->calculate([
            'Přeplatek z vyúčtování služeb' => '3200.25',
            'Nedoplatek z vyúčtování spotřeby elektřiny' => '1500',
            'Jiný přeplatek' => '100',
        ]);

        $this->assertSame([3200.25, -1500.0, 100.0], $result->itemAmounts);
        $this->assertEqualsWithDelta(3300.25, $result->additions, 0.001);
        $this->assertEqualsWithDelta(1500.0, $result->deductions, 0.001);
        $this->assertEqualsWithDelta(1800.25, $result->balance, 0.001);
        $this->assertSame('Přeplatek', $result->balanceText);
    }

    public function test_damage_is_owed_by_the_tenant(): void
    {
        $result = $this->calculate(['Přeplatek nájemného' => '1000', 'Vada/poškození' => '1500.50']);

        $this->assertEqualsWithDelta(-500.5, $result->balance, 0.001);
        $this->assertSame('Nedoplatek', $result->balanceText);
    }

    public function test_settled(): void
    {
        $result = $this->calculate(['Přeplatek nájemného' => '0.3', 'Nedoplatek nájemného' => '0.1', 'Jiný nedoplatek' => '0.2']);

        $this->assertEqualsWithDelta(0.0, $result->balance, 0.001);
        $this->assertSame('Vyrovnáno', $result->balanceText);
    }

    public function test_rejects_other_settlement_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $other = (new \ReflectionClass(DepositSettlementData::class))->newInstanceWithoutConstructor();
        (new TotalSettlementCalculator())->calculate($other);
    }

    private function calculate(array $items): TotalSettlementResult
    {
        return (new TotalSettlementCalculator())->calculate(TotalSettlementData::fromArray([
            'landlordName' => 'x', 'landlordAddress' => 'x',
            'propertyAddress' => 'x', 'propertyType' => 'x',
            'tenantName' => 'x', 'tenantAddress' => 'x',
            'depositItems' => array_keys($items), 'depositItemsPrice' => array_values($items),
        ]));
    }
}
