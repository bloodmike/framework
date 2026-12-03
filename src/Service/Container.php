<?php

namespace Framework\Service;

use InvalidArgumentException;
use ReflectionClass;
use RuntimeException;

/**
 * Контейнер сервисов и настроек
 *
 * @author mkoshkin
 */
class Container {
    /**
     * @var Config массив с конфигурацией инстанса
     */
    protected Config $Config;
    
    /**
     * @var array массив с конфигурацией сервисов, доступных через контейнер
     */
    protected array $services;
    
    /**
     * @var array массив с объектами сервисов, лежащими в контейнере
     */
    protected array $instances;

    /**
     * @var array
     */
    protected array $customServices;
    
    /**
     * @var array хэшмэп с именами сервисов, которые установлены в контейнер через Container::set
     */
    protected array $customServiceNamesMap;
	
    /**
     * @var static
     */
    public static $inst;
    
    /**
     * @param string $environment имя окружения
     * @param array|string $configSrc массив - параметры конфигурации, строка - путь к файлам конфигурации
     * @param ?array $services массив с описанием служб (если null - описание берется из ./services.php)
     */
    public function __construct(string $environment, $configSrc = './../config/', ?array $services = null) {
        if (is_string($configSrc)) {
            $configSrc = require_once($configSrc . $environment . '.php');
        }
        $this->Config = new Config($configSrc);
        $this->services = ($services !== null) ? $services : require_once('./services.php');
        $this->instances = [];
        $this->customServices = [];
        
        if (!is_array($this->services)) {
            throw new InvalidArgumentException('Не удалось загрузить описание сервисов');
        }
        
        // :TODO: убрать
        if (self::$inst === null) {
            self::$inst = $this;
        }
    }

    /**
     * @param string $environment
     * @param string $configPath
     * @param string $servicesPath
     *
     * @return self
     */
    public static function create(string $environment, string $configPath = './../config/', string $servicesPath = './services.php'): self {
        return new self('', require_once($configPath . $environment . '.php'), require_once($servicesPath));
    }

    /**
     * Очищает контейнер от всех объектов
     *
     * @return $this
     */
    public function clear() {
        $this->instances = [];
        return $this;
    }
	
	/**
	 * Сохранить имя сервиса, установленного в контейнер вручную
	 * 
	 * @param string $name имя сервиса
	 */
	private function saveCustomService(string $name) {
		$this->customServiceNamesMap[$name] = true;
	}
	
	/**
	 * @param string $name имя сервиса
	 * 
	 * @return bool существует ли в конфигурации сервис с указанным именем
	 */
	private function serviceExists(string $name): bool {
		return array_key_exists($name, $this->services);
	}
	
	/**
	 * @param string $name имя сервиса
	 * 
	 * @return Info объект с описанием сервиса
	 * 
	 * @throws RuntimeException если сервиса нет в конфигурации
	 */
	private function createServiceInfo(string $name): Info {
		if (!$this->serviceExists($name)) {
			throw new RuntimeException('Service [' . $name . '] not found');
		}

		return new Info($this->services[$name]);
	}
    
    /**
     * @param string $name имя сервиса
     * 
     * @return mixed объект указанного сервиса
     * 
     * @throws RuntimeException если сервис не найден
     */
    public function get(string $name) {
        if ($name == 'service_container') {
            return $this;
        } elseif ($name == 'service_config') {
            return $this->Config;
        }
        
        if (!array_key_exists($name, $this->instances)) {
            $ServiceInfo = $this->createServiceInfo($name);
            
            $args = [];
            foreach ($ServiceInfo->getArguments() as $argName) {
                $firstChar = mb_substr($argName, 0, 1);
		
                switch ($firstChar) {
                    case '@':
                        // имя другого сервиса начинается с собачки
                        $args[] = $this->get(ltrim($argName, '@'));
                        break;
                    case '\\':
                        // имя класса начинается со слэша
                        $args[] = $argName;
                        break;
                    case '#':
                        $args[] = mb_substr($argName, 1);
                        break;
                    case '>':
                        // использовать файл в качестве источника параметров
                        $args[] = require(mb_substr($argName, 1));
                        break;
                    default:
                        $args[] = $this->getParameter($argName);
                        break;
                }
            }
            
            $className = $ServiceInfo->getClassName();
			$generatorClassName = $ServiceInfo->getGeneratorClassName();
            $method = $ServiceInfo->getMethod();
            
            if ($method == '') {
                $reflection = new ReflectionClass($className);
                $this->instances[$name] = $reflection->newInstanceArgs($args);
            } else {
                $this->instances[$name] = call_user_func_array(
					[
						($generatorClassName != '' ? $generatorClassName : $className), 
						$method
					], 
					$args);
            }
        }
        
        return $this->instances[$name];
    }
    
    /**
     * @param string $parameterName имя параметра
     * 
     * @return bool существует ли указанный параметр конфигурации
     */
    public function hasParameter(string $parameterName): bool {
        return $this->Config->has($parameterName);
    }
    
    /**
     * @param string $parameterName имя параметра, 
     *                              для указания вложенных параметров нужно разделять имена точками
     * 
     * @return mixed значение указанного параметра
     * 
     * @throws InvalidArgumentException если указанного параметра нет в конфигурации
     */
    public function getParameter(string $parameterName) {
        return $this->Config->get($parameterName);
    }
    
    /**
     * @param string $name имя объекта
     * 
     * @return bool инициализирован ли объект
     */
    public function has(string $name): bool {
        return array_key_exists($name, $this->instances);
    }
    
    /**
     * Поместить в указанное поле переданный объект.
	 * Если в поле должен храниться какой-либо сервис - команда Container::clear очистит его от установленного значения.
     * 
     * @param string $name поле контейнера
     * @param mixed $value помещаемый объект
     * 
     * @return $this
     */
    public function set(string $name, $value) {
		if ($this->serviceExists($name)) {
			$this->saveCustomService($name);
		}
		
        $this->instances[$name] = $value;
        return $this;
    }

    /**
     * @return array данные о сервисах проекта
     */
    public function getServicesInfo(): array {
        return $this->services;
    }
}
