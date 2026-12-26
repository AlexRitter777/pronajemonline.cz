<?php

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\Enums\MeterType;
use DateTime;

abstract class Calculator
{

    abstract public function calculate(SettlementData $d) : SettlementResult;

    protected function twoDatesMonthDiff(
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $finishDate,
        int $precision = 2
    ): float {

        $start = $startDate;
        $finish = $finishDate;

        if ($finish < $start) {
            return 0.0;
        }

        // Finish date is inclusive
        $endExclusive = $finish->modify('+1 day');

        $result = 0.0;
        $cursor = $start;

        while ($cursor < $endExclusive) {
            $daysInMonth = (int) $cursor->format('t');

            $nextMonth = $cursor
                ->modify('last day of this month')
                ->modify('+1 day');

            $sliceEnd = min($nextMonth, $endExclusive);

            $days = $cursor->diff($sliceEnd)->days;

            $result += $days / $daysInMonth;

            $cursor = $nextMonth;
        }

        return round($result, $precision);
    }

    protected function metersDifSum(
        MeterType $utility,
        array $names,
        array $initialValues,
        array $endValues,
        float $coefficient = 1
     ) : float
    {
        $i = 0;
        $result = 0;
        foreach ($names as $name) {
            if (preg_match("/{$utility->label()}/", $name)) {
                $diff = $endValues[$i] - $initialValues[$i];
                // Heating meters are rounded one by one, so the sum equals the rows shown to the tenant
                $result += $utility === MeterType::HEATING ? round($diff * $coefficient, 2) : $diff;
            }
            $i++;
        }
        if ($utility === MeterType::HEATING){
            $result = round($result, 2);
        }
        return $result;

    }

    public function coefficientUT($coefficientArray) : float
    {
        if (isset($coefficientArray)){
            $finalCoefficient = round(array_product($coefficientArray), 3);
        } else {
            $finalCoefficient = 1;
        }
        return $finalCoefficient;
    }

    public function costsPerPeriod(float $period, array $costs = []) : array
    {
        $result['commonCosts'] = array_sum($costs);
        $result['costsPerPeriod'] = round($result['commonCosts']/$period, 2);

        return $result;
    }

    public function costsPerPeriodArray($period, $costs=[]) : array
    {
        $result = [];
        foreach ($costs as $cost) {
            $result[] = round($cost/$period, 2);
        }

        return $result;
    }


    public function totalValue($quantity, $value) : float
    {
        if (empty($value)) {
            $value = 0;
        }
        if (empty($quantity)) {
            $quantity = 0;
        }
        return round ($quantity * $value, 2);

    }

    public function totalValuePerPeriodArray($period, $values = []) : array
    {
        $result = [];
        if ($values) {
            foreach ($values as $value) {
                $result[] = round($value * $period, 2);
            }
        }

        return $result;
    }



    /**
     * Costs and balance of a settlement with a single meter (electricity, universal):
     * monthly price, price per consumed unit and additional costs.
     */
    protected function singleMeterCosts(
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $finishDate,
        float $initialValue,
        float $endValue,
        float $priceMonth,
        float $priceUnit,
        float $priceAdd,
        float $advancedPayments,
    ): array {
        $rentMonths = $this->twoDatesMonthDiff($startDate, $finishDate);
        $consumption = $this->diffValue($initialValue, $endValue);

        $monthlyTotal = $this->totalValue($rentMonths, $priceMonth);
        $consumptionTotal = $this->totalValue($consumption, $priceUnit);

        $allCostsTotal = $this->costsPerPeriod($rentMonths, [$monthlyTotal, $consumptionTotal, $priceAdd]);

        $final = $this->finalCalculation($advancedPayments, $allCostsTotal['commonCosts']);

        // Keys are named arguments of the result classes
        return [
            'rentMonths' => $rentMonths,
            'consumption' => $consumption,
            'monthlyTotal' => $monthlyTotal,
            'consumptionTotal' => $consumptionTotal,
            'allCostsTotal' => $allCostsTotal,
            'balance' => $final['value'],
            'balanceText' => $final['text'],
        ];
    }

    public function diffValue($startValue, $endValue) : float
    {

        return round($endValue - $startValue, 3);

    }

    public function zeroArrayConversion ($desc = [], $values = []) : array
    {

        for ($i = 0; $i < count($desc); $i++) {
            if ($desc[$i]) {
                if (preg_match('~nedoplatek|vada/poškození~iu', $desc[$i])) {
                    $values[$i] = $values[$i] * (-1);
                }
            }

        }


        return $values;

    }

    /**
     * Signed amounts of settlement items and their sums:
     * přeplatek is in the tenant's favour, nedoplatek and damage are owed by the tenant.
     *
     * @return array{amounts: float[], additions: float, deductions: float}
     */
    protected function itemsTotals(array $items, array $prices): array
    {
        $amounts = $this->zeroArrayConversion($items, $prices);

        return [
            'amounts' => $amounts,
            'additions' => round(array_sum(array_filter($amounts, static fn(float $amount): bool => $amount > 0)), 2),
            'deductions' => round(abs(array_sum(array_filter($amounts, static fn(float $amount): bool => $amount < 0))), 2),
        ];
    }

    public function zeroConversion ($value) : float
    {
        return $value * (-1);
    }

    public function finalCalculation($advancedPayments, $totalCosts) : array
    {

        if (empty($advancedPayments)) {
            $advancedPayments = 0;
        }

        // Round first: float noise must not turn a settled account into an arrears one
        $diff = round($advancedPayments - $totalCosts, 2);
        $result['value'] = $diff;

        if($diff > 0) {

            $result['text'] = 'Přeplatek';
        } else if ($diff == 0) {

            $result['text'] = 'Vyrovnáno';
        } else {

            $result['text'] = 'Nedoplatek';
        }

        return $result;

    }


    protected function diffValues(array $initialValues, array $endValues, float $coefficient, array $meters) : array
    {
        $result = [];

        $heatingMeter = MeterType::HEATING->label();

        for ($i=0; $i < count($initialValues); $i++) {
            $result['noCoeff'][$i] = $endValues[$i] - $initialValues[$i];
            if (preg_match("/{$heatingMeter}/", $meters[$i])) {
                $result['coeff'][$i] = $coefficient;
                $result['coeffView'][$i] = $this->coefficientView($coefficient);
            } else {
                $result['coeff'][$i] = 1.0;
                $result['coeffView'][$i] = '—';
            }
            $result['final'][$i] = round(($result['noCoeff'][$i] * $result['coeff'][$i]), 2);
        }

        return $result;
    }

    /** The coefficient is calculated with three decimals: 0,935, but 0,72 and 1,00. */
    private function coefficientView(float $coefficient): string
    {
        return preg_replace('/(,\d{2})0$/', '$1', number_format($coefficient, 3, ',', ' '));
    }

}
