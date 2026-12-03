<?php

namespace Framework\TestCases\Service;

use Framework\Service\InfoChecker;
use Framework\TestCases\Mocks\Container\TestServiceA;

/**
 * @author Mikhail P. Koshkin <bloodmike.ru@gmail.com>
 */
class InfoCheckerTest extends \PHPUnit\Framework\TestCase {

    /**
     * Тестирует случай корректного вызова
     *
     * @covers \Framework\Service\InfoChecker::setService
     *
     * @dataProvider dp_setService_ok
     *
     * @param string $case
     * @param string $serviceName
     * @param array $serviceInfo
     */
    public function test_setService_ok($case, $serviceName, $serviceInfo) {
        $this->expectNotToPerformAssertions();
        $InfoChecker = new InfoChecker();
        try {
            $InfoChecker->setService($serviceName, $serviceInfo);
        } catch (\Exception $Exception) {
            $this->fail($case . ': ' . $Exception->getMessage());
        }
    }

    /**
     * Тестирует случай вызова, приводящего к ReflectionException
     *
     * @covers \Framework\Service\InfoChecker::setService
     */
    public function test_setService_reflectionException() {
        $this->expectException(\ReflectionException::class);
        $InfoChecker = new InfoChecker();
        $InfoChecker->setService('serviceA', [
            'class' => TestServiceA::class,
            'method' => 'mambaNambaFive',
            'args' => [],
        ]);
    }

    /**
     * @return array данные для теста testSetServiceOk
     */
    public static function dp_setService_ok() {
        return [
            [
                'Простой вызов с массивом параметров',
                'container',
                [
                    'class' => TestServiceA::class,
                    'args' => [
                        'site',
                        'config',
                    ],
                ],
            ],
            [
                'Простой вызов c одним параметром',
                'container',
                [
                    'class' => TestServiceA::class,
                    'args' => 'site',
                ],
            ],
        ];
    }
}