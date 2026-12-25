<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Concerns\ParsesSettlementItems;
use app\DTO\Contracts\SettlementData;
use DateTimeImmutable;

final readonly class DepositSettlementData implements SettlementData
{
    use ParsesSettlementItems;

    public function __construct(
        public string            $landlordName,
        public string            $landlordAddress,
        public ?string           $accountNumber,
        public string            $propertyAddress,
        public string            $propertyType,
        public string            $tenantName,
        public string            $tenantAddress,
        public DateTimeImmutable $contractStartDate,
        public DateTimeImmutable $contractFinishDate,
        public ?string           $rentFinishReason,

        // One entry per settlement item, all five arrays share the same indexes
        /** @var string[] */
        public array             $depositItems,
        /** @var float[] amounts as entered, always positive */
        public array             $depositItemsPrice,
        /** @var string[] Y-m-d, empty for items with a description */
        public array             $itemsStartDate,
        /** @var string[] Y-m-d, empty for items with a description */
        public array             $itemsFinishDate,
        /** @var string[] empty for items with a period */
        public array             $damageDesc,

        public float             $deposit,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            ...self::itemsFromArray($data),
            landlordName:       $data['landlordName'],
            landlordAddress:    $data['landlordAddress'],
            accountNumber:      $data['accountNumber'] ?? null,
            propertyAddress:    $data['propertyAddress'],
            propertyType:       $data['propertyType'],
            tenantName:         $data['tenantName'],
            tenantAddress:      $data['tenantAddress'],
            contractStartDate:  new DateTimeImmutable($data['contractStartDate']),
            contractFinishDate: new DateTimeImmutable($data['contractFinishDate']),
            rentFinishReason:   $data['rentFinishReason'] ?? null,
            deposit:            self::toFloat($data['deposit']),
        );
    }

    /** Most columns of depositcalc are nullable, so old rows may contain NULLs. */
    public static function fromDatabase(array $data): self
    {
        return new self(
            ...self::itemsFromDatabase($data),
            landlordName:       $data['landlord_name'] ?? '',
            landlordAddress:    $data['landlord_address'] ?? '',
            accountNumber:      $data['account_number'] ?? null,
            propertyAddress:    $data['property_address'] ?? '',
            propertyType:       $data['property_type'] ?? '',
            tenantName:         $data['tenant_name'] ?? '',
            tenantAddress:      $data['tenant_address'] ?? '',
            contractStartDate:  new DateTimeImmutable($data['contract_start_date']),
            contractFinishDate: new DateTimeImmutable($data['contract_finish_date']),
            rentFinishReason:   $data['rent_finish_reason'] ?? null,
            deposit:            self::toFloat($data['deposit'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'landlordName' => $this->landlordName,
            'landlordAddress' => $this->landlordAddress,
            'accountNumber' => $this->accountNumber,
            'propertyAddress' => $this->propertyAddress,
            'propertyType' => $this->propertyType,
            'tenantName' => $this->tenantName,
            'tenantAddress' => $this->tenantAddress,
            'contractStartDate' => $this->contractStartDate,
            'contractFinishDate' => $this->contractFinishDate,
            'rentFinishReason' => $this->rentFinishReason,
            'depositItems' => $this->depositItems,
            'depositItemsPrice' => $this->depositItemsPrice,
            'itemsStartDate' => $this->itemsStartDate,
            'itemsFinishDate' => $this->itemsFinishDate,
            'damageDesc' => $this->damageDesc,
            'deposit' => $this->deposit,
        ];
    }
}
