<?php

namespace app\Enums;

enum SettlementType : string
{
    case SERVICES = 'services';
    case EASY_SERVICES = 'simple-services';
    case UNIVERSAL = 'universal';
    case ELECTRO = 'electro';
    case TOTAL = 'total';
    case DEPOSIT = 'deposit';


    public function label(): string
    {
        return match ($this) {

            self::SERVICES => 'Vyúčtování služeb',

            self::EASY_SERVICES => 'Zjednodušené vyúčtování služeb',

            self::ELECTRO => 'Vyúčtování spotřeby elektřiny',

            self::UNIVERSAL => 'Univerzální vyúčtování',

            self::DEPOSIT => 'Vyúčtování kauce',

            self::TOTAL => 'Souhrnné vyúčtování',
        };
    }

    public function entity(): string
    {
        return match ($this) {
            self::SERVICES => 'servicesSettlement',

            self::EASY_SERVICES => 'simpleSettlement',

            self::ELECTRO => 'electricitySettlement',

            self::UNIVERSAL => 'universalSettlement',

            self::DEPOSIT => 'depositSettlement',

            self::TOTAL => 'totalSettlement',
        };
    }

    public function data() : string
    {
        return match ($this) {
            self::EASY_SERVICES => 'SimpleServicesSettlementData',

            self::SERVICES => 'ServicesSettlementData',

            self::ELECTRO => 'ElectricitySettlementData',

            self::TOTAL => 'TotalSettlementData',

            self::UNIVERSAL => 'universalSettlementData',

            self::DEPOSIT => 'DepositSettlementData',
        };

    }



    /** Whether the type already has its form, calculator and result page in /settlements. */
    public function isImplemented(): bool
    {
        return match ($this) {
            self::SERVICES, self::EASY_SERVICES, self::ELECTRO, self::DEPOSIT, self::TOTAL => true,
            default => false,
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {

            $options[$case->value] = $case->label();
        }

        return $options;
    }




}
