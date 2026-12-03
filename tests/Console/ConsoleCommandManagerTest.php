<?php

namespace Framework\TestCases\Command;

use Framework\Command\Argument;
use Framework\Command\Console\ConsoleCommandManager;
use PHPUnit\Framework\TestCase;

/**
 * Набор тестов менеджера консольных команд
 *
 * @covers \Framework\Console\ConsoleCommandManager
 *
 * @author mkoshkin
 */
class ConsoleCommandManagerTest extends TestCase {

    /**
     * Тестирует парсинг переданных через консоль аргументов
     *
     * @covers \Framework\Console\ConsoleCommandManager::parseArgs
     *
     * @dataProvider dp_parseArgs
     *
     * @param array $argv
     * @param array $Arguments
     * @param array $expectedData
     */
    public function test_parseArgs(array $argv, array $Arguments, array $expectedData) {
        array_unshift($argv, 'index.php');
        $ConsoleCommandManager = new ConsoleCommandManager($argv);
        $ArgumentsData = $ConsoleCommandManager->parseArgs($Arguments);
        $this->assertEquals($expectedData, $ArgumentsData->getAll());
    }

    /**
     * @return array данные для тест testParseArgs
     */
    public static function dp_parseArgs() {
        return [
            [
                [],
                [],
                [],
            ],
            [
                ['--help'],
                [
                    Argument::create('help', '', '', false),
                ],
                [
                    'help' => 1,
                ],
            ],
            [
                ['-h'],
                [
                    Argument::create('help', 'h', '', false),
                ],
                [
                    'help' => 1,
                ],
            ],
            [
                ['--help', '2'],
                [
                    Argument::create('help', '', '', false),
                ],
                [
                    'help' => 1,
                ],
            ],
            [
                ['--help', '-l', '-t'],
                [
                    Argument::create('help', '', '', false),
                    Argument::create('lol', 'l', '', true),
                    Argument::create('top', '', '', true),
                ],
                [
                    'help' => 1,
                    'lol' => null,
                ],
            ],
            [
                ['--help', '-l', 'happy', '-t', '-l', 'mamma'],
                [
                    Argument::create('help', '', '', false),
                    Argument::create('lol', 'l', '', true),
                    Argument::create('top', 't', '', true),
                ],
                [
                    'help' => 1,
                    'lol' => ['happy', 'mamma'],
                    'top' => null,
                ],
            ],
        ];
    }
}