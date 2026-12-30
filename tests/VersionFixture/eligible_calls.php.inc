<?php

declare(strict_types=1);

\MonkeysLegion\Framework\HttpBootstrap::run(__DIR__);
new \MonkeysLegion\Search\Engine\NullEngine();
