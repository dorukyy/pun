<?php

namespace PunParentMethodQuery;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

use function PHPStan\Testing\assertType;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|\PunParentMethodQuery\Entry query()
 * @method static \Illuminate\Database\Eloquent\Builder|\PunParentMethodQuery\Entry newQuery()
 * @method static \PunParentMethodQuery\Entry|null newModelQuery()
 * @method static \PunParentMethodQuery\Entry pick()
 */
class Entry extends Model
{
}

class AuditEntry extends Entry
{
    /** @return Builder<static> */
    public static function recent(): Builder
    {
        assertType('Illuminate\Database\Eloquent\Builder<static(PunParentMethodQuery\AuditEntry)>', static::query());

        return static::query()->where('created_at', '>', '2026-01-01');
    }
}

/**
 * @method static \Illuminate\Database\Eloquent\Builder|\PunParentMethodQuery\Own query()
 */
class Own extends Model
{
}

/**
 * @method static \PunParentMethodQuery\Base make()
 */
class Base
{
    /** @param array<mixed> $arguments */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        return null;
    }
}

class Derived extends Base
{
}

function create(): AuditEntry
{
    assertType('Illuminate\Database\Eloquent\Builder<PunParentMethodQuery\AuditEntry>', AuditEntry::query());
    assertType('Illuminate\Database\Eloquent\Builder<PunParentMethodQuery\AuditEntry>', AuditEntry::newQuery());
    assertType('PunParentMethodQuery\Entry|null', AuditEntry::newModelQuery());
    assertType('PunParentMethodQuery\Entry', AuditEntry::pick());
    assertType('Illuminate\Database\Eloquent\Builder<PunParentMethodQuery\Entry>', Entry::query());
    assertType('Illuminate\Database\Eloquent\Builder<PunParentMethodQuery\Own>', Own::query());
    assertType('PunParentMethodQuery\Base', Derived::make());

    return AuditEntry::query()->create([]);
}
