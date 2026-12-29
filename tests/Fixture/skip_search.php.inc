<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Search\Engine as Legacy;
use MonkeysLegion\Search\Engines as Canonical;
use Other\NullEngine;

function aliases(Legacy\NullEngine $engine, string $class): Legacy\NullEngine
{
    $id = Legacy\NullEngine::class;
    $other = 'MonkeysLegion\\Search\\Engine\\NullEngine';
    new $id();
    new $class();
    new Legacy\CustomEngine();
    new Canonical\NullEngine();
    new NullEngine();
    new class {};

    return $engine;
}
