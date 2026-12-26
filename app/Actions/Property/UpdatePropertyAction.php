<?php

declare(strict_types=1);

namespace app\Actions\Property;

use app\DTO\PropertyData;
use app\Exceptions\RecordNotFoundException;
use app\Exceptions\RecordNotUpdatedException;
use app\Models\Property;
use app\Services\Property\PropertyPersonsService;

final class UpdatePropertyAction
{
    public function __construct(private PropertyPersonsService $personsService)
    {}

    public function execute(Property $property, PropertyData $data, int $propertyId, int $userId): void
    {
        $record = $property->getOneRecordById((string)$propertyId, $userId);

        if (!$record) {
            throw new RecordNotFoundException('Nemovitost nebyla nalezena.');
        }

        $this->personsService->assertBelongToUser($data, $userId);

        $updated = $property->updateAll($data->toDatabase() + [
            'updated_at' => date('Y-m-d H:i:s'),
        ], $record);

        if (!$updated) {
            throw new RecordNotUpdatedException();
        }
    }
}
