<?php

if (! function_exists('array_is_list')) {
    /**
     * @param array<mixed> $array
     */
    function array_is_list(array $array): bool
    {
        return $array === [] || array_keys($array) === range(0, count($array) - 1);
    }
}
