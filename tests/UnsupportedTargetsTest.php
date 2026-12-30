<?php

declare(strict_types=1);

namespace MonkeysLegion\Rector\Tests;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

final class UnsupportedTargetsTest extends AbstractRectorTestCase
{
    #[DataProvider('versions')]
    #[RunInSeparateProcess]
    public function testDoesNotRewriteWithoutSupportedTargets(): void
    {
        $this->doTestFile(__DIR__ . '/VersionFixture/eligible_calls.php.inc');
    }

    public static function versions(): Iterator
    {
        yield 'unsupported-targets' => [];
        yield 'no-targets' => [];
        yield 'new-major-targets' => [];
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/set.php';
    }

    protected function provideComposerJsonFilePath(): string
    {
        // Rector reads this during setUp() and caches rule registration per test class.
        return __DIR__ . '/config/' . $this->dataName() . '.json';
    }
}
