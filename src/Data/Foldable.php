<?php

$foldrArray = function ($f, $init, $xs) {
    $acc = $init;
    for ($i = \count($xs) - 1; $i >= 0; $i--) {
        $acc = $f($xs[$i], $acc);
    }
    return $acc;
};
$exports['foldrArray'] = $foldrArray;

$foldlArray = function ($f, $init, $xs) {
    $acc = $init;
    for ($i = 0, $len = \count($xs); $i < $len; $i++) {
        $acc = $f($acc, $xs[$i]);
    }
    return $acc;
};
$exports['foldlArray'] = $foldlArray;

return $exports;
