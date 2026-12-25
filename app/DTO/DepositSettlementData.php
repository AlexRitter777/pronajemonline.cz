<?php

declare(strict_types=1);

namespace app\DTO;

use app\DTO\Concerns\CastsScalars;
use app\DTO\Contracts\SettlementData;
use DateTimeImmutable;

final readonly class DepositSettlementData implements SettlementData
{
    use CastsScalars;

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
        $items = array_values($data['depositItems'] ?? []);
        $count = count($items);

        return new self(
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
            depositItems:       $items,
            depositItemsPrice:  self::toFloatArray(self::alignTo($count, $data['depositItemsPrice'] ?? [])),
            itemsStartDate:     self::alignTo($count, $data['itemsStartDate'] ?? []),
            itemsFinishDate:    self::alignTo($count, $data['itemsFinishDate'] ?? []),
            damageDesc:         self::alignTo($count, $data['damageDesc'] ?? []),
            deposit:            self::toFloat($data['deposit']),
        );
    }

    /** Most columns of depositcalc are nullable, so old rows may contain NULLs. */
    public static function fromDatabase(array $data): self
    {
        $items = self::explodeField($data['deposit_items'] ?? '');
        $count = count($items);

        return new self(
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
            depositItems:       $items,
            depositItemsPrice:  self::toFloatArray(self::alignTo($count, self::explodeSparse($data['deposit_items_price'] ?? ''))),
            itemsStartDate:     self::alignTo($count, self::explodeSparse($data['items_start_date'] ?? '')),
            itemsFinishDate:    self::alignTo($count, self::explodeSparse($data['items_finish_date'] ?? '')),
            damageDesc:         self::alignTo($count, self::explodeSparse($data['damage_desc'] ?? '')),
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

    /** Exactly one value per item, missing ones become empty strings. */
    private static function alignTo(int $count, array $values): array
    {
        return array_slice(array_pad(array_values($values), $count, ''), 0, $count);
    }
}
