<?php

namespace app\Support;

use RedBeanPHP\R;

class Account
{
    public function personProps($table) : array {

        $result = [];
        $temp = 0;
        $userID = $_SESSION['user_id'];
        $personId = $table . '_id';
        $personProp = R::getAll("SELECT id,{$personId},address FROM property WHERE user_id = :user_id ORDER BY {$personId}", [':user_id' => $userID] );
        if($personProp) {
            foreach ($personProp as $id => $value) {

                if ($value[$personId] == $temp) {
                    $result[$value[$personId]] = 'Více nemovitostí';
                } else {
                    $result[$value[$personId]] = $value['address'];
                }
                $temp = $value[$personId];
            }
        }

        return $result;

    }

    public function propertyList($personId, $table) : array {

        $column = $table . '_id';
        return R::getAll("SELECT id,address FROM property WHERE {$column} = :{$column} AND user_id = :user_id",
            [":{$column}" => $personId, ':user_id' => $_SESSION['user_id']]
        );

    }

    public function createCalculationsBatch(array $calculations, int $userID)  {
        $result =[];
        foreach ($calculations as $calcName => $tableName) {
            $calculation = R::findAll($tableName, "user_id=? ORDER BY created_at DESC LIMIT 0, 5", [$userID]);

            if (!$calculation){
                $result[$calcName] = null;
            }else{
                $result[$calcName] = $calculation;
            }

        }

        if(!empty(array_filter($result))) return $result;

        return null;
    }
}
