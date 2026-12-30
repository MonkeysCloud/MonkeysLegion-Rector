<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Framework\HttpBootstrap as Legacy;
use Other\Application;

// Preserve the explicit application root and its comments.
Legacy::run(basePath: /* project root */ __DIR__);
\MonkeysLegion\Framework\HttpBootstrap::RUN('/srv/example');
-----
<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Framework\HttpBootstrap as Legacy;
use Other\Application;

// Preserve the explicit application root and its comments.
\MonkeysLegion\Framework\Application::create(basePath: /* project root */ __DIR__)->run();
\MonkeysLegion\Framework\Application::create('/srv/example')->RUN();
