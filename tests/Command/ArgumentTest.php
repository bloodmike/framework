<?php

namespace Framework\TestCases\Command;

use Framework\Command\Argument;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Тесты методов параметра команды
 *
 * @author mkoshkin
 */
#[CoversClass(Argument::class)]
class ArgumentTest extends TestCase {
    
    /**
     * Тестирует попытку назначить некорректное имя параметру
     * 
     * @covers \Framework\Command\Argument::setName
     * 
     * @dataProvider dp_testSetName_bad
     * 
     * @param string $name имя параметра
     */
    public function test_setName_bad($name) {
        $this->expectException(InvalidArgumentException::class);
        $Argument = new Argument();
        $Argument->setName($name);
        $this->fail('Удалось назначить некорректное имя параметру');
    }
    
    /**
     * @return array данные для теста test_setName_bad
     */
    public static function dp_testSetName_bad() {
        return [
            [''],
            ['a'],
            ['--zyid'],
            ['-123mogo'],
        ];
    }
    
    /**
     * Тестирует выставление аргументу корректного имени
     * 
     * @covers \Framework\Command\Argument::setName
     * @covers \Framework\Command\Argument::getName
     */
    public function test_setName_ok() {
        $Argument = new Argument();
        $Argument->setName('ab');
        $Argument->setName('01');
        $Argument->setName('delta2');
        $this->assertEquals('delta2', $Argument->getName());
    }
    
    /**
     * Тестирует попытку назначить некорректное короткое имя параметру
     * 
     * @covers \Framework\Command\Argument::setShortName
     * 
     * @dataProvider dp_setShortName_bad
     * 
     * @param string $shortName некорректное короткое имя параметра
     */
    public function test_setShortName_bad($shortName) {
        $this->expectException(InvalidArgumentException::class);
        $Argument = new Argument();
        $Argument->setShortName($shortName);
        $this->fail('Удалось назначить некорректное короткое имя параметру');
    }
    
    /**
     * @return array данные для теста testSetShortNameBad
     */
    public static function dp_setShortName_bad() {
        return [
            [''],
            ['*'],
            ['-a'],
            ['aa'],
            ['90a'],
        ];
    }
    
    /**
     * Тестирует назначение короткого имени параметру
     * 
     * @covers \Framework\Command\Argument::setShortName
     * @covers \Framework\Command\Argument::getShortName
     */
    public function test_setShortName_ok() {
        $Argument = new Argument();
        $Argument->setShortName('0');
        $Argument->setShortName('A');
        $Argument->setShortName('c');
        $this->assertEquals('c', $Argument->getShortName());
    }
    
    
    /**
     * Тестирует назначение описания параметру
     * 
     * @covers \Framework\Command\Argument::setDescription
     * @covers \Framework\Command\Argument::getDescription
     */
    public function test_setDescription() {
        $Argument = new Argument('Description');
        $this->assertEquals('Description', $Argument->getDescription());
        
        $Argument->setDescription('Myth');
        $this->assertEquals('Myth', $Argument->getDescription());
    }
    
    /**
     * Тестирует парсинг данных из $argv
     * 
     * @covers \Framework\Command\Argument::parseData
     * 
     * @dataProvider dp_parseData
     * 
     * @param array $args - данные $argv
     * @param array $expected - ожидаемый результат вызова
     */
    public function test_parseData(array $args, array $expected) {
        $this->assertEquals($expected, Argument::parseData($args)->getAll());
    }
    
    /**
     * @return array источник данных для теста testParseData
     */
    public static function dp_parseData() {
        return [
            [
                ["index.php"],
                []
            ],
            [
                ["index.php", "-a"],
                [
                    "a" => null
                ]
            ],
            [
                ["test.php", "-a", "18", "-a", "--bro", "--gamma", "x", "-2", "alfa"],
                [
                    "a"     => ["18", null],
                    "bro"   => null,
                    "gamma" => "x",
                    "2"     => "alfa"
                ]
            ],
        ];
    }
    
    /**
     * Тестирует получение "лучшего" имени параметра
     * 
     * @covers \Framework\Command\Argument::getBestName
     */
    public function test_getBestName() {
        $Argument = new Argument();
        $this->assertEquals("", $Argument->getBestName());
        $this->assertEquals("s", $Argument->setShortName("s")->getBestName());
        $this->assertEquals("long", $Argument->setName("long")->getBestName());
    }
}
