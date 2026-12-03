<?php

namespace Framework\DB;

use Framework\Data\DBObjectId;
use Framework\Data\DBStorable;
use InvalidArgumentException;

/**
 * Класс DBLoader
 *
 * @author Mikhail P. Koshkin <bloodmike.ru@gmail.com>
 */
class DBLoader {
    
    /**
     * @var DB
     */
    private DB $db;
    
    /**
     * @param DB $db
     */
    public function __construct(DB $db) {
        $this->db = $db;
    }
	
    /**
	 * @deprecated since version 0.2
     * 
     * @param DBObjectId $obj
     * @param int $id
     * 
     * @return boolean
     */
    public function loadById(DBObjectId $obj, int $id): bool {
        if ($this->db !== null && $id > 0) {
            $row = $this->db->fetchRow("SELECT * FROM `" . $obj->getTable() . "` WHERE id=" . $id . " LIMIT 1");
            if ($row !== null) {
                $obj->fetch($row);
                return true;
            }
        }
        return false;
    }
    
    /**
     * @deprecated since version 0.2
     * 
     * @param DBObjectId $object
     * @param int $id
     * 
     * @return DBObjectId
     */
    public function loadAndReturn(DBObjectId $object, int $id) {
        if ($this->db !== null && $id > 0) {
            $row = $this->db->fetchRow("SELECT * FROM `" . $object->getTable() . "` WHERE id=" . $id . " LIMIT 1");
            if ($row !== null) {
                return $object->fetch($row);
            }
        }
        
        return null;
    }
    
    /**
     * @deprecated since version 0.2
     * 
     * @param DBStorable $obj
     * @param array $keys
     * @return boolean
     */
    public function loadByKeys(DBStorable $obj, array $keys) {
        if ($this->db !== null && count($keys) > 0) {
            $a = [];
            foreach ($keys as $k => $v) {
                $a[] = "`$k`='" . $this->db->escape_string($v) . "'";
            }
            
            $data = $this->db->fetchRow("SELECT * FROM `" . $obj->getTable() . "` WHERE " . implode(' AND ', $a) . " LIMIT 1");
            if ($data !== null) {
                $obj->fetch($data);
                return true;
            }
        }
        
        return false;
    }
    
    /**
	 * @deprecated since version 0.2
     * 
     * @param DBStorable $obj
     * @param array $keys
     * @return DBStorable|null
     */
    public function loadAndReturnByKeys(DBStorable $obj, array $keys) {
        if ($this->db !== null && count($keys) > 0) {
            $a = [];
            foreach ($keys as $k => $v) {
                $a[] = "`$k`='" . $this->db->escape_string($v) . "'";
            }
            
            $data = $this->db->fetchRow("SELECT * FROM `" . $obj->getTable() . "` WHERE " . implode(' AND ', $a) . " LIMIT 1");
            if ($data !== null) {
                return $obj->fetch($data);
            }
        }
        
        return null;
    }
    
    /**
     * @param string $classname класс, объекты которого будут собраны
     * @param string $query sql-запрос
     * @param string $keyColumn столбец уникальных значений, по которым в массиве будут разложены объекты
     * 
     * @throws InvalidArgumentException если передан несуществующий класс
     * 
     * @return object[] массив объектов указанного класса, собранных из данных запроса
     */
    public function loadListFromQuery(string $classname, string $query, string $keyColumn = ''): array {
        if (!class_exists($classname)) {
            throw new InvalidArgumentException();
        }
        
        $array = $this->db->fetchAll($query, $keyColumn);
        foreach ($array as $key => $row) {
            $array[$key] = new $classname($row);
        }
        
        return $array;
    }
    
	/**
	 * TODO: переместить в более подходящий класс
	 * @param DBStorable $object
	 * @param array $sourceRow
	 * @param string $classPrefix
	 * @return DBStorable
	 */
	public function fetchWithPrefix(DBStorable $object, array &$sourceRow, string $classPrefix = '') {
            $vars = array_keys(get_object_vars($object));

            foreach ($vars as $varName) {
                if (array_key_exists($classPrefix . $varName, $sourceRow)) {
                    $object->fetchKey($varName, $sourceRow[$classPrefix . $varName]);
                }
            }

            return $object;
	}
}
