<?php

declare(strict_types=1);

namespace Calculators;

use app\DTO\ServicesSettlementData;
use app\DTO\SimpleServicesSettlementData;
use app\DTO\SimpleServicesSettlementResult;
use app\Support\Calculators\CalculatorFactory;
use app\Support\Calculators\SimpleServicesSettlementCalculator;
use PHPUnit\Framework\TestCase;

final class SimpleServicesSettlementCalculatorTest extends TestCase
{
    public function test_factory_creates_calculator_for_simple_services(): void
    {
        $this->assertInstanceOf(
            SimpleServicesSettlementCalculator::class,
            CalculatorFactory::create('simple-services')
        );
    }

    public function test_year_and_monthly_costs(): void
    {
        $result = $this->calculate([1500, 1200.50, 100], 0);

        $this->assertEqualsWithDelta(2800.50, $result->servicesCostTotal['commonCosts'], 0.001);
        $this->assertEqualsWithDelta(233.38, $result->servicesCostTotal['costsPerPeriod'], 0.001); // 233.375
        $this->assertSame([125.0, 100.04, 8.33], $result->oneCostPerPeriod);
    }

    /** @dataProvider balances */
    public function test_balance(array $costs, float $advance, float $balance, string $text): void
    {
        $result = $this->calculate($costs, $advance);

        $this->assertEqualsWithDelta($balance, $result->balance, 0.001);
        $this->assertSame($text, $result->balanceText);
    }

    public static function balances(): array
    {
        return [
            'overpaid' => [[1000, 500], 2000.75, 500.75, 'Přeplatek'],
            'underpaid' => [[1000, 500.40], 1000, -500.40, 'Nedoplatek'],
            'settled' => [[1000, 500], 1500, 0.0, 'Vyrovnáno'],
            'no advance' => [[1000], 0, -1000.0, 'Nedoplatek'],
            // 0.1 + 0.2 !== 0.3 in floats, but it is a settled account
            'settled despite float noise' => [[0.1, 0.2], 0.3, 0.0, 'Vyrovnáno'],
        ];
    }

    public function test_rejects_other_settlement_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $other = (new \ReflectionClass(ServicesSettlementData::class))->newInstanceWithoutConstructor();
        (new SimpleServicesSettlementCalculator())->calculate($other);
    }

    private function calculate(array $costs, float $advance): SimpleServicesSettlementResult
    {
        return (new SimpleServicesSettlementCalculator())->calculate(SimpleServicesSettlementData::fromArray([
            'landlordName' => 'x', 'landlordAddress' => 'x',
            'propertyAddress' => 'x', 'propertyType' => 'x',
            'tenantName' => 'x', 'tenantAddress' => 'x',
            'rentYearDate' => '2025',
            'pausalniNaklad' => array_fill(0, count($costs), 'Odpad'),
            'servicesCost' => $costs,
            'advancedPayments' => $advance,
        ]));
    }
}
