<?php

declare(strict_types=1);

namespace MonkeysLegion\Rector\Tests;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

final class MonkeysLegion2xSetTest extends AbstractRectorTestCase
{
    #[DataProvider('fixtures')]
    public function testFixture(string $fixture): void
    {
        $this->doTestFile($fixture);
    }

    public static function fixtures(): Iterator
    {
        yield from self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/set.php';
    }

    protected function provideComposerJsonFilePath(): string
    {
        return __DIR__ . '/config/supported-targets.json';
    }
}
