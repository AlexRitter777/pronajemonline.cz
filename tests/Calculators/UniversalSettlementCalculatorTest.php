<?php

declare(strict_types=1);

namespace Calculators;

use app\DTO\UniversalSettlementData;
use app\DTO\UniversalSettlementResult;
use app\DTO\ServicesSettlementData;
use app\Support\Calculators\CalculatorFactory;
use app\Support\Calculators\UniversalSettlementCalculator;
use PHPUnit\Framework\TestCase;

final class UniversalSettlementCalculatorTest extends TestCase
{
    public function test_factory_creates_calculator_for_universal(): void
    {
        $this->assertInstanceOf(UniversalSettlementCalculator::class, CalculatorFactory::create('universal'));
    }

    public function test_all_cost_components(): void
    {
        $result = $this->calculate([
            'initialValueUniversal' => '100.5', 'endValueUniversal' => '350.75',
            'universalPriceOne' => '6.45', 'universalPriceMonth' => '150.50', 'universalPriceAdd' => '99.90',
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
            'universalPriceOne' => '', 'universalPriceMonth' => '',
            'universalPriceAdd' => '6230.09', 'advancedPayments' => '11900',
        ]);

        $this->assertSame(0.0, $result->monthlyTotal);
        $this->assertSame(0.0, $result->consumptionTotal);
        $this->assertEqualsWithDelta(5669.91, $result->balance, 0.001);
        $this->assertSame('Přeplatek', $result->balanceText);
    }

    public function test_settled(): void
    {
        $result = $this->calculate(['universalPriceAdd' => '1000.10', 'advancedPayments' => '1000.10']);

        $this->assertEqualsWithDelta(0.0, $result->balance, 0.001);
        $this->assertSame('Vyrovnáno', $result->balanceText);
    }

    /** @dataProvider mediums */
    public function test_medium_and_unit(string $calcType, string $medium, string $unit): void
    {
        $result = $this->calculate(['universalCalcType' => $calcType]);

        $this->assertSame([$medium, $unit], [$result->medium, $result->unit]);
    }

    public function mediums(): array
    {
        return [
            ['Vyúčtování spotřeby plynu', 'Plyn', 'm³'],
            ['Vyúčtování spotřeby vody', 'Voda', 'm³'],
            ['Vyúčtování stočného', 'Splašková kanalizace', 'm³'],
            'old records only' => ['Vyúčtování spotřeby elektřiny', 'Elektřina', 'kWh'],
            'unknown' => ['', 'Médium', 'm. j.'],
        ];
    }

    public function test_rejects_other_settlement_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $other = (new \ReflectionClass(ServicesSettlementData::class))->newInstanceWithoutConstructor();
        (new UniversalSettlementCalculator())->calculate($other);
    }

    private function calculate(array $data): UniversalSettlementResult
    {
        return (new UniversalSettlementCalculator())->calculate(UniversalSettlementData::fromArray($data + [
            'landlordName' => 'x', 'landlordAddress' => 'x',
            'propertyAddress' => 'x', 'propertyType' => 'x',
            'tenantName' => 'x', 'tenantAddress' => 'x',
            'universalCalcType' => 'Vyúčtování spotřeby plynu',
            'rentStartDate' => '2025-01-01', 'rentFinishDate' => '2025-06-30',
            'initialValueUniversal' => '0', 'endValueUniversal' => '100', 'meterNumberUniversal' => 'T1',
        ]));
    }
}
