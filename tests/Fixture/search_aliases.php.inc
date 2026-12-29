<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Search\Engine as Legacy;
use MonkeysLegion\Search\Engine\MeilisearchEngine as Meili;
use Other\NullEngine;

function engines(): array
{
    return [
        new Legacy\ElasticsearchEngine(...arguments()),
        new Meili(host: url(), apiKey: token()),
        new \MonkeysLegion\Search\Engine\NullEngine(),
        new Legacy\OpenSearchEngine(),
        new Legacy\SolrEngine(),
        new Legacy\TypesenseEngine(),
    ];
}
-----
<?php

declare(strict_types=1);

namespace App;

use MonkeysLegion\Search\Engine as Legacy;
use MonkeysLegion\Search\Engine\MeilisearchEngine as Meili;
use Other\NullEngine;

function engines(): array
{
    return [
        new \MonkeysLegion\Search\Engines\ElasticsearchEngine(...arguments()),
        new \MonkeysLegion\Search\Engines\MeilisearchEngine(host: url(), apiKey: token()),
        new \MonkeysLegion\Search\Engines\NullEngine(),
        new \MonkeysLegion\Search\Engines\OpenSearchEngine(),
        new \MonkeysLegion\Search\Engines\SolrEngine(),
        new \MonkeysLegion\Search\Engines\TypesenseEngine(),
    ];
}
