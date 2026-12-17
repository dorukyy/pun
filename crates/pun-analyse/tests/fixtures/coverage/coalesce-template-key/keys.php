<?php

declare(strict_types=1);

namespace CoalesceTemplateKey;

/**
 * @template TKey of array-key
 * @param array<TKey, mixed> $data
 * @return array<TKey, mixed>
 */
function copyAll(array $data): array
{
    $isAudit = ($data['kind'] ?? null) === 'audit';
    \PHPStan\dumpType($data);

    $result = [];
    foreach ($data as $key => $value) {
        $result[$key] = $isAudit ? null : $value;
    }

    return $result;
}

/**
 * @template TKey of array-key
 * @param array<TKey, mixed> $data
 */
function readKind(array $data): mixed
{
    $kind = $data['kind'] ?? null;
    \PHPStan\dumpType($data);

    return $kind;
}

/**
 * @template TKey of array-key
 * @param array<TKey, mixed> $data
 */
function hasNoKind(array $data): bool
{
    $missing = ($data['kind'] ?? null) === null;
    \PHPStan\dumpType($data);

    return $missing;
}

/**
 * @template TKey of int
 * @param array<TKey, mixed> $data
 */
function intKeys(array $data): mixed
{
    $first = $data[0] ?? null;
    \PHPStan\dumpType($data);

    return $first;
}

/**
 * @template TKey of array-key
 * @param array<TKey, mixed> $data
 * @return array<mixed>
 */
function writeKind(array $data, bool $c): array
{
    if ($c) {
        $data['kind'] = 1;
    }
    \PHPStan\dumpType($data);

    return $data;
}
