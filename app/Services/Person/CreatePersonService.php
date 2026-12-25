<?php

namespace app\Services\Person;

use app\Exceptions\RecordNotCreatedException;

class CreatePersonService
{

    public function create(object $data, object $model, string $userId) : string
    {
        // for more entities better to have interfaces for models (saveAll)  and dto with getters
        $personId = $model->saveAll([
            'name' => $data->name,
            'address' => $data->address,
            'phone_number' => $data->phone,
            'email' => $data->email,
            'account' => $data->account,
            'user_id' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if(!$personId){
            throw new RecordNotCreatedException();
        }

        return $personId;

    }

}