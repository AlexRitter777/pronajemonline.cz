<?php

namespace pronajem\base;

use pronajem\Db;
use pronajem\libs\Pagination;
use RedBeanPHP\R as R;

/**
 * Abstract base model class that provides common functionality for working with the database.
 *
 * Initializes the database connection upon construction and provides generic methods for
 * reading, saving and deleting records of the model's table. Derived model classes are expected to implement
 * specific business logic and data validation, enhancing flexibility and reusability.
 */
abstract class Model {

    protected $table;

    /**
     * Initializes the database connection and resolves the table name.
     */
    public function __construct() {
        Db::instance();

        $this->table = $this->table ?? $this->inferTableName();
    }

    /**
     * Infers the database table name from the class name using snake_case conversion.
     *
     * @return string The inferred table name in snake_case format.
     */
    private function inferTableName() : string
    {

        $className = (new \ReflectionClass($this))->getShortName();

        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));

    }

    public function getPaginatedRecords(
        int $perPage,
        ?string $search = null,
        array $searchColumns = [],
        ?int $userId = null,
        string $orderBy = 'ORDER BY created_at DESC'
    ): PaginatedResult {

        if (!$userId && !is_admin()) {
            throw new \Exception('Access denied', 403);
        }

        foreach ($searchColumns as $column) {
            if (!$this->checkIfColumnExists($this->table, $column)) {
                throw new \Exception("Column {$column} does not exist");
            }
        }

        [$where, $params] = $this->buildWhereClause($search, $searchColumns, $userId);

        $total = R::count($this->table, $where, $params);

        $pagination = new Pagination($perPage, $total);

        $start = (int) $pagination->getStart();

        $sql = trim("{$where} {$orderBy} LIMIT {$start}, {$perPage}");

        return new PaginatedResult(
            pagination: $pagination,
            records: R::findAll($this->table, $sql, $params)
        );
    }

    public function getAllRecords(
        string $search = null,
        array $searchColumns = [],
        ?int $userId = null,
        $orderBy = 'ORDER BY name DESC'
    ) : array
    {
        if (!$userId && !is_admin()) {
            throw new \Exception('Access denied', 403);
        }

        foreach ($searchColumns as $column) {
            if (!$this->checkIfColumnExists($this->table, $column)) {
                throw new \Exception("Column {$column} does not exist");
            }
        }

        [$where, $params] = $this->buildWhereClause($search, $searchColumns, $userId);

        $sql = trim("{$where} {$orderBy}");

        return R::findAll($this->table, $sql, $params);
    }

    private function buildWhereClause(
        ?string $search,
        array $searchColumns,
        ?int $userId
    ): array {
        $conditions = [];
        $params = [];

        if ($userId) {
            $conditions[] = 'user_id = ?';
            $params[] = $userId;
        }

        if ($search !== null && $search !== '' && !empty($searchColumns)) {
            $orParts = [];
            foreach ($searchColumns as $column) {
                $orParts[] = "{$column} LIKE ?";
                $params[] = '%' . $search . '%';
            }
            $conditions[] = '(' . implode(' OR ', $orParts) . ')';
        }

        $where = !empty($conditions) ? implode(' AND ', $conditions) : '';

        return [$where, $params];
    }

    public function getRecordsByIds(array $ids, int $userId = null) : array
    {
        if (!$userId && !is_admin()) {
            throw new \Exception('Access denied', 403);
        }

        if(empty($ids)) {
            return [];
        }

        $conditions = [
            'id IN (' . R::genSlots($ids) . ')',
        ];

        $params = $ids;

        if ($userId !== null) {
            array_unshift($conditions, 'user_id = ?');
            array_unshift($params, $userId);
        }

        return R::getAssoc(
            sprintf(
                'SELECT id, name FROM `%s` WHERE %s',
                $this->table,
                implode(' AND ', $conditions)
            ),
            $params
        );

    }

    public function getOneRecordById(string $recordId, int $userId = null) {

        if($userId) {
            return R::findOne($this->table, 'id=? AND user_id=?',[$recordId, $userId]);
        }

        if(is_admin()){
            return R::findOne($this->table, 'id=?',[$recordId]);
        }

        throw new \Exception('Access dinied', 403);

    }

    public function getOneRecordAsArray(string $recordId, ?int $userId = null): ?array
    {
        $bean = $this->getOneRecordById($recordId, $userId);

        return $bean ? $bean->export() : null;
    }

    private function checkIfColumnExists(string $table, string $column) : bool {
        $columns = R::inspect($table);
        return array_key_exists($column, $columns);
    }

    public function saveAll($data) {
        $bean = R::dispense($this->table);
        foreach ($data as $k => $v){

            $bean->$k = $v;

        }
        return R::store($bean);
    }

    public function updateAll($data, $bean) {
        foreach ($data as $k => $v){

            $bean->$k = $v;

        }
        return R::store($bean);
    }

    public function deleteOneRecordbyIdAndUserId(string $recordId, string $userId){

        $record = $this->getOneRecordById($recordId, $userId);
        if(!$record) {
            return false;
        }
        R::trash($record);
        return true;

    }
}
