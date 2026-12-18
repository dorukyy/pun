<?php

declare(strict_types=1);

namespace App;

final class Lists
{
    public function narrow(mixed $item): void
    {
        if (array_is_list($item)) {
            \PHPStan\dumpType($item);
        }

        \PHPStan\dumpType(array_is_list($item) ? $item : [$item]);
    }
}
