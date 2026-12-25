<?php

declare(strict_types=1);

namespace app\actions\Property;

use app\Exceptions\RecordNotFoundException;
use app\Models\Property;

final class DestroyPropertyAction
{
    public function execute(Property $property, int $propertyId, int $userId): void
    {
        if (!$property->deleteOneRecordbyIdAndUserId((string)$propertyId, (string)$userId)) {
            throw new RecordNotFoundException('Nemovitost nebyla nalezena.');
        }
    }
}
