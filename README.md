# MonkeysLegion Rector

An opt-in, development-only Rector set for mechanical migrations in MonkeysLegion 2.x apps. It requires PHP 8.4+ (within PHP 8.x) and Rector 2.9 or later in the 2.x line. It does not depend on the MonkeysLegion CLI or runtime packages, and `ml upgrade:check` does not invoke it.

## Try the local candidate

The package is not published. In a **disposable app checkout**, with its intended MonkeysLegion versions already installed, add the package through a Composer path repository. Use the absolute path to this checkout:

```sh
composer config repositories.monkeyslegion-rector path /absolute/path/to/MonkeysLegion-Rector
composer require --dev monkeyscloud/monkeyslegion-rector:dev-feat/phase-5-rector
```

This branch constraint is for local testing only. Do not ship it or enable dev stability in a released app. Add the following to the app's `rector.php`, or add just the set to an existing configuration:

```php
<?php

declare(strict_types=1);

use MonkeysLegion\Rector\Set\MonkeysLegionSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/app'])
    ->withSets([MonkeysLegionSetList::MONKEYSLEGION_2X]);
```

Run Rector from the app root. Review the dry-run diff, including any changes from sets you already have enabled, before applying:

```sh
vendor/bin/rector process --dry-run
vendor/bin/rector process
```

Restrict paths to application-owned PHP. Do not process `vendor/`, generated files, or `.ml.php` templates. Include an entry point only if your application owns it. Review unused imports separately, then run your app tests and smoke checks.

## Rules in `MONKEYSLEGION_2X`

| Rule | Target | Rewrite and limits |
| --- | --- | --- |
| `ReplaceExplicitHttpBootstrapRector` | `monkeyscloud/monkeyslegion` `>=2.2.0 <3.0` | `HttpBootstrap::run(__DIR__)` → `Application::create(__DIR__)->run()`, using the resolved framework class. Also accepts a non-empty literal string and the `basePath:` named argument. The only intended observable difference is removal of the shim's deprecation notice. Omitted, empty, or computed paths are left alone: the shim has a framework-relative fallback. Dynamic calls, callable references, unpacking and other signatures are not rewritten. This only helps 2.x apps still calling the compatibility shim; it is not a 1.x upgrade. |
| `UseCanonicalSearchEngineRector` | `monkeyscloud/monkeyslegion-search` `^1.2` (independently versioned in Framework 2.x) | Inside direct `new` expressions, switch `MonkeysLegion\Search\Engine\…` to `MonkeysLegion\Search\Engines\…` for Elasticsearch, Meilisearch, Null, OpenSearch, Solr and Typesense. The 1.2.0 aliases name the same classes, so the constructor and arguments do not change. This is not a migration of pre-1.2.0 adapter behavior. Class strings, `::class`, type declarations, DI keys and dynamic constructors are left alone. |

Rector's Composer package constraints skip rules whose target version is missing or outside the declared range. For libraries, Rector considers the declared minimum compatibility version. The set does not update dependencies or write configuration.

### Evidence and manual migrations

- Framework [`2.2.0` shim](https://github.com/MonkeysCloud/MonkeysLegion/blob/2.2.0/src/Framework/HttpBootstrap.php) and [`2.4.0` shim](https://github.com/MonkeysCloud/MonkeysLegion/blob/2.4.0/src/Framework/HttpBootstrap.php) delegate to `Application::create(basePath: $basePath)->run()` after replacing an empty path.
- Search [`1.2.0` alias registrations](https://github.com/MonkeysCloud/MonkeysLegion-Search/blob/1.2.0/src/Compatibility/engine-aliases.php) explicitly map all six class names.
- Query [`2.2.0`](https://github.com/MonkeysCloud/MonkeysLegion-Query/blob/2.2.0/src/Query/QueryBuilder.php) does not provide `orderByRaw()`, so the roadmap's raw ordering rewrite is **not included**. Review SQL ordering expressions manually; do not turn dynamic input into raw SQL. Any future rule must verify a released target and preserve the emitted sort direction.
- HTTP's legacy error renderers are separate types, not exact aliases. Session middleware IDs can have custom bindings and exclusions. MLC/database/logging migrations require checking effective config, precedence and defaults. None is automatically rewritten.

## Package checks

```sh
composer update
composer validate --strict
composer test
```

Fixtures exercise the registered set with supported, older, missing and newer-major target package versions. They cover aliased and fully qualified names, named arguments, comments, and cases that must not change. CI checks PHP 8.4 and 8.5 with lowest and highest admissible dependencies.
