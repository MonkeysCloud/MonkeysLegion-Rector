<?php

declare(strict_types=1);

use MonkeysLegion\Rector\Rector\New_\UseCanonicalSearchEngineRector;
use MonkeysLegion\Rector\Rector\StaticCall\ReplaceExplicitHttpBootstrapRector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rules([
        ReplaceExplicitHttpBootstrapRector::class,
        UseCanonicalSearchEngineRector::class,
    ]);
};
