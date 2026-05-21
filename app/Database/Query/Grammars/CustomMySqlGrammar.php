<?php

namespace App\Database\Query\Grammars;

use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\Grammars\MySqlGrammar;

class CustomMySqlGrammar extends MySqlGrammar
{
    /**
     * Wrap the given JSON selector.
     *
     * @param  string  $value
     * @return string
     */
    protected function wrapJsonSelector($value)
    {
        $parts = explode('->', $value, 2);
        $field = $this->wrap($parts[0]);

        if (count($parts) > 1) {
            $key = trim($parts[1], '"\' ');

            return "SUBSTRING_INDEX(SUBSTRING_INDEX({$field}, '\"{$key}\":\"', -1), '\"', 1)";
        }

        return $field;
    }

    /**
     * Wrap the given JSON selector for boolean values.
     *
     * @param  string  $value
     * @return string
     */
    protected function wrapJsonBooleanSelector($value)
    {
        return $this->wrapJsonSelector($value);
    }

    /**
     * Add a "where null" clause to the query for JSON fields (MySQL 5.1 compatible).
     *
     * @param  array  $where
     * @return string
     */
    protected function whereNull(Builder $query, $where)
    {
        $columnValue = (string) $this->getValue($where['column']);

        if ($this->isJsonSelector($columnValue)) {
            $parts = explode('->', $columnValue, 2);
            $field = $this->wrap($parts[0]);
            $key = trim($parts[1], '"\' ');

            return "({$field} is null or {$field} not like '%\"{$key}\":%')";
        }

        return parent::whereNull($query, $where);
    }

    /**
     * Add a "where not null" clause to the query for JSON fields (MySQL 5.1 compatible).
     *
     * @param  array  $where
     * @return string
     */
    protected function whereNotNull(Builder $query, $where)
    {
        $columnValue = (string) $this->getValue($where['column']);

        if ($this->isJsonSelector($columnValue)) {
            $parts = explode('->', $columnValue, 2);
            $field = $this->wrap($parts[0]);
            $key = trim($parts[1], '"\' ');

            return "({$field} is not null and {$field} like '%\"{$key}\":%')";
        }

        return parent::whereNotNull($query, $where);
    }
}
