<?php

declare(strict_types=1);

namespace app\Services\Calculations;


use pronajem\base\Model;

final class SaveCalculationService
{

    public function saveCalculation(Model $model, array $data, float $result, int $userId)
    {

        $prepared = $this->prepareData($data);

        $prepared['created_at'] = date('Y-m-d H:i:s');
        $prepared['updated_at'] = date('Y-m-d H:i:s');
        $prepared['result'] = $result;
        $prepared['user_id'] = $userId;

        return $model->saveAll($prepared);

    }

    public function updateCalculation(Model $model, array $data, float $result, int $id, int $userId): ?int
    {
        $record = $model->getOneRecordById((string) $id, $userId);

        if ($record === null) {
            return null;
        }

        $prepared = $this->prepareData($data);
        $prepared['updated_at'] = date('Y-m-d H:i:s');
        $prepared['result'] = $result;

        return $model->updateAll($prepared, $record);
    }

    private function prepareData(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = "^" . implode("^", $value);
            }
            $data[$key] = $value;
        }
        return $data;
    }




}
