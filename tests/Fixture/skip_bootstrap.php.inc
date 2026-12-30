<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Framework\Application;
use MonkeysLegion\Framework\HttpBootstrap as Legacy;
use Other\HttpBootstrap;

function bootstrap(string $path, string $method, string $class, array $arguments): void
{
    Legacy::run();
    Legacy::run('');
    Legacy::run($path);
    Legacy::run(dirname(__DIR__));
    Legacy::run(...$arguments);
    Legacy::run(...);
    Legacy::run(path: __DIR__);
    Legacy::run(__DIR__, 'extra');
    Legacy::{$method}(__DIR__);
    $class::run(__DIR__);
    Legacy::other(__DIR__);
    HttpBootstrap::run(__DIR__);
    Application::create(__DIR__)->run();
    $callback = [Legacy::class, 'run'];
}
