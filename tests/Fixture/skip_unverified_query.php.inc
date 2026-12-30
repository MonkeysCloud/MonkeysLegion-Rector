<?php

declare(strict_types=1);

use MonkeysLegion\Query\Query\QueryBuilder;

function sortUsers(QueryBuilder $query, string $column): void
{
    $query->orderBy('LOWER(name)');
    $query->orderBy('name', 'DESC');
    $query->orderBy($column);
}
