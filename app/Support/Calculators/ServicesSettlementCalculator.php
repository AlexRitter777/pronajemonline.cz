<?php

declare(strict_types=1);

namespace app\Support\Calculators;

use app\DTO\Contracts\SettlementData;
use app\DTO\Contracts\SettlementResult;
use app\DTO\ServicesSettlementData;
use app\DTO\ServicesSettlementResult;
use app\Enums\MeterType;

final class ServicesSettlementCalculator extends Calculator
{
    public function calculate(SettlementData $d): SettlementResult
    {

        $d instanceof ServicesSettlementData
            || throw new \InvalidArgumentException(
            self::class . ' expects ServicesSettlementData, got ' . $d::class
            );

        // Calculate diff in months
        $calcMonths = $this->twoDatesMonthDiff($d->calcStartDate, $d->calcFinishDate);
        $rentMonths = $this->twoDatesMonthDiff($d->rentStartDate, $d->rentFinishDate);

        // Final heating coefficient
        $coefficient = $this->coefficientUT($d->coefficientValue);

        // Total meter readings
        $hotWaterSum  = $this->metersDifSum(MeterType::HOT_WATER, $d->appMeters, $d->initialValue, $d->endValue);
        $coldWaterSum = $this->metersDifSum(MeterType::COLD_WATER, $d->appMeters, $d->initialValue, $d->endValue);
        $heatingSum   = $this->metersDifSum(MeterType::HEATING,  $d->appMeters, $d->initialValue, $d->endValue, $coefficient);

        // Meter readings and coefficient presentation
        $diffMetersValues = $this->diffValues($d->initialValue, $d->endValue, $coefficient, $d->appMeters);

        // Services
        $servicesCostTotal = $this->costsPerPeriod($calcMonths, $d->servicesCost);
        $oneCostPerPeriod  = $this->costsPerPeriodArray($calcMonths, $d->servicesCost);
        $oneCostRent       = $this->totalValuePerPeriodArray($rentMonths, $oneCostPerPeriod);

        // Fixed part utilities amounts
        $hotWaterConstTotal = $this->costsPerPeriod($calcMonths, [$d->constHotWaterPrice]);
        $heatingConstTotal  = $this->costsPerPeriod($calcMonths, [$d->constHeatingPrice]);

        // Consumption part utilities amounts
        $hotWaterVarTotal        = $this->totalValue($d->hotWaterPrice, $hotWaterSum);
        $coldWaterVarTotal       = $this->totalValue($d->coldWaterPrice, $coldWaterSum);
        $coldForHotWaterVarTotal = $this->totalValue($d->coldForHotWaterPrice, $hotWaterSum);

        // Heating
        if ($d->heatingPrice > 0) {
            $heatingPrice    = $d->heatingPrice;
            $heatingVarTotal = $this->totalValue($heatingPrice, $heatingSum);
        } elseif ($d->changedHeatingCosts > 0 && $d->heatingYearSum > 0) {
            $heatingPrice    = round($d->changedHeatingCosts / $d->heatingYearSum, 2);
            $heatingVarTotal = $this->totalValue($heatingPrice, $heatingSum);
        } else {
            $heatingPrice    = 0.0;
            $heatingVarTotal = 0.0;
        }

        // Totals
        $servicesCostRentTotal = $this->totalValue($servicesCostTotal['costsPerPeriod'], $rentMonths);

        $hotWaterConstRentTotal   = $this->totalValue($rentMonths, $hotWaterConstTotal['costsPerPeriod']);
        $hotWaterTotal            = $this->costsPerPeriod($rentMonths, [$hotWaterConstRentTotal, $hotWaterVarTotal]);
        $hotWaterVarTotalPerMonth = round($hotWaterVarTotal / $rentMonths, 2);

        $heatingConstRentTotal   = $this->totalValue($rentMonths, $heatingConstTotal['costsPerPeriod']);
        $heatingTotal            = $this->costsPerPeriod($rentMonths, [$heatingConstRentTotal, $heatingVarTotal]);
        $heatingVarTotalPerMonth = round($heatingVarTotal / $rentMonths, 2);

        $coldWaterTotal               = $this->costsPerPeriod($rentMonths, [$coldWaterVarTotal, $coldForHotWaterVarTotal]);
        $coldWaterTotalPerMonth       = round($coldWaterVarTotal / $rentMonths, 2);
        $coldForHotWaterTotalPerMonth = round($coldForHotWaterVarTotal / $rentMonths, 2);

        $allCostsTotal = $this->costsPerPeriod($rentMonths, [
            $servicesCostRentTotal,
            $hotWaterTotal['commonCosts'],
            $heatingTotal['commonCosts'],
            $coldWaterTotal['commonCosts'],
        ]);

        // Apply correction coefficients
        $servicesCostCorrection = round($this->totalValue($d->servicesCostCorrection, $servicesCostRentTotal) / 100, 2);
        $servicesCostRentCorrected = $servicesCostRentTotal + $servicesCostCorrection;
        $servicesCostRentCorrectionTotal = $this->costsPerPeriod($rentMonths, [$servicesCostRentCorrected]);

        $hotWaterCorrection = round($this->totalValue($d->hotWaterCorrection, $hotWaterTotal['commonCosts']) / 100, 2);
        $hotWaterCorrected = $hotWaterTotal['commonCosts'] + $hotWaterCorrection;
        $hotWaterCorrectionTotal = $this->costsPerPeriod($rentMonths, [$hotWaterCorrected]);

        $heatingCorrection = round($this->totalValue($d->heatingCorrection, $heatingTotal['commonCosts']) / 100, 2);
        $heatingCorrected = $heatingTotal['commonCosts'] + $heatingCorrection;
        $heatingCorrectionTotal = $this->costsPerPeriod($rentMonths, [$heatingCorrected]);

        $coldWaterCorrection = round($this->totalValue($d->coldWaterCorrection, $coldWaterTotal['commonCosts']) / 100, 2);
        $coldWaterCorrected = $coldWaterTotal['commonCosts'] + $coldWaterCorrection;
        $coldWaterCorrectionTotal = $this->costsPerPeriod($rentMonths, [$coldWaterCorrected]);

        $priceCorrectionRows = array_values(array_filter([
            [
                'key' => 'services',
                'before' => $servicesCostRentTotal,
                'percent' => $d->servicesCostCorrection,
                'correction' => $servicesCostCorrection,
                'after' => $servicesCostRentCorrected,
            ],
            [
                'key' => 'hotWater',
                'before' => $hotWaterTotal['commonCosts'],
                'percent' => $d->hotWaterCorrection,
                'correction' => $hotWaterCorrection,
                'after' => $hotWaterCorrected,
            ],
            [
                'key' => 'heating',
                'before' => $heatingTotal['commonCosts'],
                'percent' => $d->heatingCorrection,
                'correction' => $heatingCorrection,
                'after' => $heatingCorrected,
            ],
            [
                'key' => 'coldWater',
                'before' => $coldWaterTotal['commonCosts'],
                'percent' => $d->coldWaterCorrection,
                'correction' => $coldWaterCorrection,
                'after' => $coldWaterCorrected,
            ],
        ], static fn(array $row): bool => $row['percent'] != 0.0));
        $hasPriceCorrection = $priceCorrectionRows !== [];
        $priceCorrectionTotal = $this->costsPerPeriod(
            $rentMonths,
            array_column($priceCorrectionRows, 'correction')
        );

        // Totals after correction
        $allCostsCorrectionTotal = $this->costsPerPeriod($rentMonths, [
            $servicesCostRentCorrectionTotal['commonCosts'],
            $hotWaterCorrectionTotal['commonCosts'],
            $heatingCorrectionTotal['commonCosts'],
            $coldWaterCorrectionTotal['commonCosts'],
        ]);

        // Final results: ['value' => float, 'text' => string]
        $final = $this->finalCalculation($d->advancedPayments, $allCostsCorrectionTotal['commonCosts']);

        return new ServicesSettlementResult(
            input:                        $d,
            calcMonths:                   $calcMonths,
            rentMonths:                   $rentMonths,
            finalCoefficient:             $coefficient,
            hotWaterSum:                  $hotWaterSum,
            coldWaterSum:                 $coldWaterSum,
            heatingSum:                   $heatingSum,
            diffMetersValues:             $diffMetersValues,
            servicesCostTotal:            $servicesCostTotal,
            oneCostPerPeriod:             $oneCostPerPeriod,
            oneCostRent:                  $oneCostRent,
            servicesCostRentTotal:        $servicesCostRentTotal,
            hotWaterConstTotal:           $hotWaterConstTotal,
            hotWaterVarTotal:             $hotWaterVarTotal,
            hotWaterConstRentTotal:       $hotWaterConstRentTotal,
            hotWaterTotal:                $hotWaterTotal,
            hotWaterVarTotalPerMonth:     $hotWaterVarTotalPerMonth,
            heatingConstTotal:            $heatingConstTotal,
            heatingPrice:                 $heatingPrice,
            heatingVarTotal:              $heatingVarTotal,
            heatingConstRentTotal:        $heatingConstRentTotal,
            heatingTotal:                 $heatingTotal,
            heatingVarTotalPerMonth:      $heatingVarTotalPerMonth,
            coldWaterVarTotal:            $coldWaterVarTotal,
            coldForHotWaterVarTotal:      $coldForHotWaterVarTotal,
            coldWaterTotal:               $coldWaterTotal,
            coldWaterTotalPerMonth:       $coldWaterTotalPerMonth,
            coldForHotWaterTotalPerMonth: $coldForHotWaterTotalPerMonth,
            servicesCostRentCorrectionTotal: $servicesCostRentCorrectionTotal,
            hotWaterCorrectionTotal:      $hotWaterCorrectionTotal,
            heatingCorrectionTotal:       $heatingCorrectionTotal,
            coldWaterCorrectionTotal:     $coldWaterCorrectionTotal,
            allCostsCorrectionTotal:      $allCostsCorrectionTotal,
            allCostsTotal:                $allCostsTotal,
            priceCorrectionTotal:         $priceCorrectionTotal,
            priceCorrectionRows:          $priceCorrectionRows,
            hasPriceCorrection:           $hasPriceCorrection,
            balance:                      $final['value'],
            balanceText:                  $final['text'],
        );
    }
}
