<?php

namespace Framework\Data\Filter;

use Framework\DB\DB;

/**
 * Фильтр объектов.
 * Подклассы реализуют логику формирования условий для sql-запросов выборки данных из базы.
 * 
 * @abstract
 * @author Mikhail P. Koshkin <bloodmike.ru@gmail.com>
 */
abstract class Filter {
    
    /**
     * Префикс к кратким названиям таблиц в JOIN'ах
     * @var string
     */
    public string $tablePrefix = "";
    
    /**
     * @var DB
     */
    protected DB $db;
    
    /**
     * @param DB $db
     */
    public function __construct(DB $db) {
        $this->db = $db;
    }
    
    /**
     * @return DB коннектор к базе, используемый фильтром
     */
    public function getDB(): DB {
        return $this->db;
    }
    
    /**
     * Получить массив JOIN'ов запроса
     * @param   string          $tableShort краткое название главной таблицы
     * @return  array,\string
     */
    public function getJoinsArr(string $tableShort): array {
        return [];
    }
    
    /**
     * Получить строку со всеми JOIN'ами запроса
     * @param string $tableShort краткое название главной таблицы
     * @return string строка с JOIN'ами
     */
    public final function getJoins(string $tableShort): string {
        $j = $this->getJoinsArr($tableShort);
        return (count($j) > 0) ? " " . implode(' ', $j) : '';
    }
    
    /**
     * Получить массив всех условий выборки
     * @param   string          $tableShort краткое название главной таблицы
     * @return  array,\string массив условий для WHERE запроса
     */
    public function getWhereArr(string $tableShort): array {
        return [];
    }
    
    /**
     * Получить строку WHERE запроса
     * @param   string $tableShort краткое название главной таблицы
     * @return  string строка с WHERE-частью запроса
     */
    public final function getWhere(string $tableShort): string {
        $w = $this->getWhereArr($tableShort);
        return (count($w) > 0) ? " WHERE " . implode(' AND ', $w) : "";
    }
    
    /**
     * 
     * @param string $tableSmall
     * @return string
     */
    public final function getTableSmall(string $tableSmall): string {
        return $this->tablePrefix . $tableSmall;
    }
}
