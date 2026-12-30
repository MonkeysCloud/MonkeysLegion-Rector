<?php

declare(strict_types=1);

use MonkeysLegion\Rector\Set\MonkeysLegionSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()->withSets([MonkeysLegionSetList::MONKEYSLEGION_2X]);
