<?php

namespace Framework;

/**
 * Контекст запроса.
 * Класс-обёртка для удобного обращения к параметрам запроса.
 *
 * @author mike
 */
class Context {
    
    /**
     * Контейнер параметров запроса
     * @var array ссылка на массив параметров запроса
     */
    private array $data;
    
    /**
     * Сформировать объект контекста со ссылкой на массив параметров запроса.
     * @param array &$data параметры запроса
     */
    public function __construct(array &$data) {
        $this->data = $data;
    }
    
    /**
     * Получить массив параметров из указанного поля.
     *
     * @param string $field поле параметров, из которого нужно получить массив
     * @param bool $scalarAsValue использовать ли одиночное значение в качестве единственного элемента массива
     *
     * @return array возвращает массив параметров или пустой массив в случае, когда указанного поля нет в списке или в поле содержится не массив
     */
    public function getArray(string $field, bool $scalarAsValue = false): array {
        if (array_key_exists($field, $this->data)) {
            if (is_array($this->data[$field])) {
                return $this->data[$field];
            } elseif ($scalarAsValue) {
                return [$this->data[$field]];
            }
        }
        
        return [];
    }
    
    /**
     * Получить из указанного поля массив уникальных положительных целых чисел.
     *
     * @param string $field имя поля
     * @param bool $scalarAsValue использовать ли одиночное значение в качестве единственного элемента массива
     *
     * @return int[] возвращает массив уникальных положительных чисел из параметров запроса или пустой массив, если поле отсутствует или в нём содержится не массив
     */
    public function getUnsignedIntUniqueArray(string $field, bool $scalarAsValue = false): array {
        $arr = $this->getArray($field, $scalarAsValue);
        $keys = [];
        if (count($arr) > 0) {
            foreach ($arr as $id) {
                $id = (int)$id;
                if ($id > 0) {
                    $keys[$id] = true;
                }
            }
        }
        
        return array_keys($keys);
    }
    
    /**
     * 
     * @param string $field
     * @return bool
     */
    public function getBoolean(string $field): bool {
        if (array_key_exists($field, $this->data)) {
            return (bool)$this->data[$field];
        }
        
        return false;
    }
    
    /**
     * Получить дробное числовое значение из параметров запроса.
     * 
     * @param   string $field имя поля
     * 
     * @return  float дробное число из параметров или 0 если поля нет в списке параметров
     */
    public function getFloat(string $field): float {
        if (array_key_exists($field, $this->data)) {
            return (float)$this->data[$field];
        }
        
        return 0;
    }
    
    
    /**
     * Получить целочисленное значение из параметров запроса.
     *
     * @param   string $field имя поля
     * @param   int|null $min если число - минимально допустимое значение
     * @param   int|null $max если число - максимально допустимое значение
     *
     * @return  int целое число из параметров или 0 если поля нет в списке параметров
     */
    public function getInt(string $field, $min = null, $max = null): int {
        if (array_key_exists($field, $this->data)) {
            $v = (int)$this->data[$field];
        } else {
            $v = 0;
        }

        if ($min !== null) {
            $v = max($min, $v);
        }

        if ($max !== null) {
            $v = min($max, $v);
        }
        return (int)$v;
    }
    
    /**
     * 
     * @param   string $field
     * @return  string
     */
    public function getString(string $field): string {
        if (array_key_exists($field, $this->data)) {
            return (string)$this->data[$field];
        }
        
        return '';
    }

    /**
     * @param string $field
     * @param string $pattern
     *
     * @return string строковое значение параметра, если оно соответствует переданному регулярному выражению,
     *                  или пустую строку - если не соответствует
     */
    public function getMatchingString(string $field, string $pattern): string {
        if (array_key_exists($field, $this->data)) {
            $string = (string)$this->data[$field];
            if ($pattern === '') {
                return $string;
            }
            if (preg_match($pattern, $string)) {
                return $string;
            }
        }

        return '';
    }

    /**
     * @param string $field
     * @param string $characterMask
     * 
     * @return string
     */
    public function getTrimmedString(string $field, string $characterMask = " \t\n\r\0\x0B"): string {
        return trim($this->getString($field), $characterMask);
    }
    
    /**
     * Проверить, что среди параметров присутствует указанное поле.
     * @param string $field имя поля
     * @return bool TRUE если поле есть среди параметров, FALSE в противном случае
     */
    public function hasField(string $field): bool {
        return array_key_exists($field, $this->data);
    }
    
    /**
     * 
     * @param   string  $field
     * @return  boolean
     * @deprecated since version 1 дублирующий метод
     */
    public function exists(string $field): bool {
        return array_key_exists($field, $this->data);
    }

    /**
     * @return bool
     */
    public function isEmpty(): bool {
        return !count($this->data);
    }
}
