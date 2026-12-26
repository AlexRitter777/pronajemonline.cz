<?php

declare(strict_types=1);

namespace Calculators;

use app\DTO\ElectricitySettlementData;
use app\DTO\ElectricitySettlementResult;
use app\DTO\ServicesSettlementData;
use app\Support\Calculators\CalculatorFactory;
use app\Support\Calculators\ElectricitySettlementCalculator;
use PHPUnit\Framework\TestCase;

final class ElectricitySettlementCalculatorTest extends TestCase
{
    public function test_factory_creates_calculator_for_electro(): void
    {
        $this->assertInstanceOf(ElectricitySettlementCalculator::class, CalculatorFactory::create('electro'));
    }

    public function test_all_cost_components(): void
    {
        $result = $this->calculate([
            'initialValueOne' => '100.5', 'endValueOne' => '350.75',
            'electroPriceKWh' => '6.45', 'electroPriceMonth' => '150.50', 'electroPriceAdd' => '99.90',
            'advancedPayments' => '2500',
        ]);

        $this->assertSame(6.0, $result->rentMonths);
        $this->assertSame(250.25, $result->consumption);
        $this->assertEqualsWithDelta(903.00, $result->monthlyTotal, 0.001);       // 6 × 150.50
        $this->assertEqualsWithDelta(1614.11, $result->consumptionTotal, 0.001);  // 250.25 × 6.45 = 1614.1125
        $this->assertEqualsWithDelta(2617.01, $result->allCostsTotal['commonCosts'], 0.001);
        $this->assertEqualsWithDelta(436.17, $result->allCostsTotal['costsPerPeriod'], 0.001);
        $this->assertEqualsWithDelta(-117.01, $result->balance, 0.001);
        $this->assertSame('Nedoplatek', $result->balanceText);
    }

    /** The whole invoice is entered as an additional cost, unit prices stay empty. */
    public function test_invoice_total_only(): void
    {
        $result = $this->calculate([
            'electroPriceKWh' => '', 'electroPriceMonth' => '',
            'electroPriceAdd' => '6230.09', 'advancedPayments' => '11900',
        ]);

        $this->assertSame(0.0, $result->monthlyTotal);
        $this->assertSame(0.0, $result->consumptionTotal);
        $this->assertEqualsWithDelta(5669.91, $result->balance, 0.001);
        $this->assertSame('Přeplatek', $result->balanceText);
    }

    public function test_settled(): void
    {
        $result = $this->calculate(['electroPriceAdd' => '1000.10', 'advancedPayments' => '1000.10']);

        $this->assertEqualsWithDelta(0.0, $result->balance, 0.001);
        $this->assertSame('Vyrovnáno', $result->balanceText);
    }

    public function test_rejects_other_settlement_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $other = (new \ReflectionClass(ServicesSettlementData::class))->newInstanceWithoutConstructor();
        (new ElectricitySettlementCalculator())->calculate($other);
    }

    private function calculate(array $data): ElectricitySettlementResult
    {
        return (new ElectricitySettlementCalculator())->calculate(ElectricitySettlementData::fromArray($data + [
            'landlordName' => 'x', 'landlordAddress' => 'x',
            'propertyAddress' => 'x', 'propertyType' => 'x',
            'tenantName' => 'x', 'tenantAddress' => 'x',
            'rentStartDate' => '2025-01-01', 'rentFinishDate' => '2025-06-30',
            'initialValueOne' => '0', 'endValueOne' => '100', 'meterNumberOne' => 'T1',
        ]));
    }
}
