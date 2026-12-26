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



    public function tenatsProps() : array {
        //muzeme prodat WHERE userID = Session userID pro mensi pole
        $result = [];
        $temp = 0;
        $userID = $_SESSION['user_id'];
        $tenantProp = R::getAll("SELECT tenant_id,address FROM property WHERE user_id = :user_id ORDER BY tenant_id", [':user_id' => $userID] );
        if($tenantProp) {
            foreach ($tenantProp as $id => $value) {

                if ($value['tenant_id'] == $temp) {
                    $result[$value['tenant_id']] = 'Více nemovitostí';
                } else {
                    $result[$value['tenant_id']] = $value['address'];
                }
                $temp = $value['tenant_id'];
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

    public function prepareData(array $data)
    {

        $loadedData = [];

        foreach ($data as $key => $value){

            if (($value['required']) == "true"){

                if(empty($value['name'])) return false;

            }

            if (isset($value['name'])){

                $loadedData[$key] = $value['name'];

            }

        }

        if (count($loadedData) !== 0 ) return $loadedData;

        return false;
    }

    public function cutLeftPart(string $string, string $symbol) : string
    {
        $positionLeft = strpos($string, $symbol);

        if($positionLeft !== false) {
            return substr($string, $positionLeft + 1);
        }

        return $string;
    }


    public function cutRightPart(string $string, string $symbol) : string
    {
        $positionRight = strrpos($string, $symbol);

        if ($positionRight !== false) {

            return substr($string, 0, $positionRight);
        }

        return $string;
    }


    /**
     * Check if calculation with specific name is exists in specific table for specific User
     *
     * @param string $calcName
     * @param string $table
     * @return bool
     */
    public function isCalculationExist(string $calcName, string $table) : bool
    {
        $userId = $_SESSION['user_id'];
        $calculation = R::findOne($table, 'calculation_name = ? AND user_id =?', [$calcName, $userId]);
        if ($calculation) {
            return true;
        }

        return false;

    }




    public function filterQueryMaker(array $conditions, string $table): array
    {

        $result = [];
        $condition = '';
        $params = [];

        $keys = array_keys($conditions);


        //$keys = $this->removeUrl($keys);//??

        foreach ($keys as $index => $value) {

            if($this->checkFilterTemplate($value)) {
                $columnTitle =  $this->cutRightPart($this->cutLeftPart($value, '_'), '_');

                if ($this->checkColumn($columnTitle, $table)){

                    if (!$condition) {
                        $condition = $columnTitle . '=? ';
                    } else {
                        $condition .= ' OR ' . $columnTitle . '=? ';
                    }
                    array_push($params, urldecode($conditions[$value]));

                }

            }

        }



        if(!empty($condition)) {
            $condition = 'AND (' . $condition . ')';
        }

        $result[0] = $condition;
        $result[1] = $params;


        return $result;


    }



    public function checkAllCalculations(array $calculations) : bool {

        foreach ($calculations as $calculation) {
            if($calculation) return true;
        }

        return false;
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


        /*$i = 0;

        foreach ($result as $key => $value) {
            if ($value) {
                $i++;
            }
        }

        if($i === count($result)) return $result;*/

        return null;
    }





    public function checkColumns(array $columns, $table) : bool {

        //get table columns titles
        $tableColumns = R::inspect($table);

        foreach ($columns as $column) {
            if(!array_key_exists($column, $tableColumns)) return false;
        }

        return true;

    }

    public function checkColumn(string $column, string $table) : bool {

        //get table columns titles
        $tableColumns = R::inspect($table);

        if(array_key_exists($column, $tableColumns)) return true;

        return false;
    }

    public function checkFilterTemplate(string $name) : bool {

        if(preg_match("~^filter_~", $name)) return true;

        return false;

    }

    public function removeDuplicateValues(array $values) : array {

        return array_unique($values);

    }

    public function removeUrl(array $params) : array {

        foreach ($params as $k => $v) {
            if (preg_match("~user/~", $v)) {
                unset($params[$k]);
            }
        }

        return $params;

    }






}