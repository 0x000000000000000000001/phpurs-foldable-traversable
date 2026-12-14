<?php
declare(strict_types=1);

namespace Test\Main;

function arrayFrom1UpTo(int $n): array
{
    $result = [];
    for ($i = 1; $i <= $n; $i++) {
        $result[] = $i;
    }
    return $result;
}

function arrayReplicate(int $n, mixed $x): array
{
    $result = [];
    for ($i = 1; $i <= $n; $i++) {
        $result[] = $x;
    }
    return $result;
}

function mkNEArray(mixed $nothing, callable $just, array $arr): mixed
{
    return \count($arr) > 0 ? $just($arr) : $nothing;
}

function foldMap1NEArray(callable $append, callable $f, array $arr): mixed
{
    $acc = $f($arr[0]);
    $len = \count($arr);
    for ($i = 1; $i < $len; $i++) {
        $acc = $append($acc)($f($arr[$i]));
    }
    return $acc;
}
