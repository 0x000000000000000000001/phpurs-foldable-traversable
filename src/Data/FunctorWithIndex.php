<?php
declare(strict_types=1);

namespace Data\FunctorWithIndex;

function mapWithIndexArray(callable $f, array $xs): array
{
    $len = \count($xs);
    if ($len === 0) {
        return [];
    }
    $result = \array_fill(0, $len, null);
    for ($i = 0; $i < $len; $i++) {
        $f1 = $f($i);
        $result[$i] = $f1($xs[$i]);
    }
    return $result;
}
