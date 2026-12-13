<?php

$_trav_array1 = static function ($a) {
    return [$a];
};
$_trav_array2 = static function ($a, $b = null) {
    if (\func_num_args() < 2) {
        return static function ($b) use ($a) {
            return [$a, $b];
        };
    }
    return [$a, $b];
};
$_trav_array3 = static function ($a, $b = null, $c = null) {
    $n = \func_num_args();
    if ($n < 2) {
        return static function ($b, $c = null) use ($a) {
            if (\func_num_args() < 2) {
                return static function ($c) use ($a, $b) {
                    return [$a, $b, $c];
                };
            }
            return [$a, $b, $c];
        };
    }
    if ($n < 3) {
        return static function ($c) use ($a, $b) {
            return [$a, $b, $c];
        };
    }
    return [$a, $b, $c];
};
$_trav_concat2 = static function ($xs, $ys = null) {
    if (\func_num_args() < 2) {
        return static function ($ys) use ($xs) {
            return \array_merge($xs, $ys);
        };
    }
    return \array_merge($xs, $ys);
};
$_trav_id = static function ($x) {
    return $x;
};

$_trav_go = static function (
    $self,
    $bot,
    $top,
    $array,
    $apply,
    $map,
    $pure,
    $f,
    $array1,
    $array2,
    $array3,
    $concat2,
) {
    switch ($top - $bot) {
        case 0:
            return $pure([]);
        case 1:
            return $map($array1, $f($array[$bot]));
        case 2:
            return $apply($map($array2, $f($array[$bot])), $f($array[$bot + 1]));
        case 3:
            return $apply(
                $apply($map($array3, $f($array[$bot])), $f($array[$bot + 1])),
                $f($array[$bot + 2]),
            );
        default:
            $pivot = $bot + ((($top - $bot) >> 2) << 1);
            $go1 = $self(
                $self,
                $bot,
                $pivot,
                $array,
                $apply,
                $map,
                $pure,
                $f,
                $array1,
                $array2,
                $array3,
                $concat2,
            );
            $go2 = $self(
                $self,
                $pivot,
                $top,
                $array,
                $apply,
                $map,
                $pure,
                $f,
                $array1,
                $array2,
                $array3,
                $concat2,
            );
            return $apply($map($concat2, $go1), $go2);
    }
};

$_trav_maybe = static function ($f, $array = null) {
    if (\func_num_args() < 2) {
        return static function ($array) use ($f) {
            $out = [];
            foreach ($array as $x) {
                $r = $f($x);
                if ($r instanceof \Data\Maybe\Data_Maybe_Just) {
                    $out[] = $r->value0;
                } else {
                    return \Data\Maybe\Data_Maybe_Nothing::$instance;
                }
            }
            return new \Data\Maybe\Data_Maybe_Just($out);
        };
    }
    $out = [];
    foreach ($array as $x) {
        $r = $f($x);
        if ($r instanceof \Data\Maybe\Data_Maybe_Just) {
            $out[] = $r->value0;
        } else {
            return \Data\Maybe\Data_Maybe_Nothing::$instance;
        }
    }
    return new \Data\Maybe\Data_Maybe_Just($out);
};

$_trav_either = static function ($f, $array = null) {
    if (\func_num_args() < 2) {
        return static function ($array) use ($f) {
            $out = [];
            foreach ($array as $x) {
                $r = $f($x);
                if ($r instanceof \Data\Either\Data_Either_Right) {
                    $out[] = $r->value0;
                } else {
                    return $r;
                }
            }
            return new \Data\Either\Data_Either_Right($out);
        };
    }
    $out = [];
    foreach ($array as $x) {
        $r = $f($x);
        if ($r instanceof \Data\Either\Data_Either_Right) {
            $out[] = $r->value0;
        } else {
            return $r;
        }
    }
    return new \Data\Either\Data_Either_Right($out);
};

$_trav_effect = static function ($f, $array = null) {
    $n = \func_num_args();
    if ($n < 2) {
        return static function ($array) use ($f) {
            $m = \func_num_args();
            $r = static function () use ($f, $array) {
                $out = [];
                foreach ($array as $x) {
                    $eff = $f($x);
                    $out[] = $eff instanceof \Closure ? $eff() : \phpurs_execute_effect($eff);
                }
                return $out;
            };
            return $m > 1 ? $r(...\array_slice(\func_get_args(), 1)) : $r;
        };
    }
    $r = static function () use ($f, $array) {
        $out = [];
        foreach ($array as $x) {
            $eff = $f($x);
            $out[] = $eff instanceof \Closure ? $eff() : \phpurs_execute_effect($eff);
        }
        return $out;
    };
    return $n > 2 ? $r(...\array_slice(\func_get_args(), 2)) : $r;
};

$_trav_identity = static function ($f, $array = null) {
    if (\func_num_args() < 2) {
        return static function ($array) use ($f) {
            $out = [];
            foreach ($array as $x) {
                $out[] = $f($x);
            }
            return $out;
        };
    }
    $out = [];
    foreach ($array as $x) {
        $out[] = $f($x);
    }
    return $out;
};

$_trav_state = static function ($f, $array = null) {
    $n = \func_num_args();
    if ($n < 2) {
        return static function ($array) use ($f) {
            $m = \func_num_args();
            if ($m >= 2) {
                $s = \func_get_arg(1);
                $out = [];
                foreach ($array as $x) {
                    $t = $f($x)($s);
                    $out[] = $t->value0;
                    $s = $t->value1;
                }
                $res = new \Data\Tuple\Data_Tuple_Tuple($out, $s);
                return $m > 2 ? $res(...\array_slice(\func_get_args(), 2)) : $res;
            }
            return static function ($s) use ($f, $array) {
                $out = [];
                foreach ($array as $x) {
                    $t = $f($x)($s);
                    $out[] = $t->value0;
                    $s = $t->value1;
                }
                return new \Data\Tuple\Data_Tuple_Tuple($out, $s);
            };
        };
    }
    if ($n >= 3) {
        $s = \func_get_arg(2);
        $out = [];
        foreach ($array as $x) {
            $t = $f($x)($s);
            $out[] = $t->value0;
            $s = $t->value1;
        }
        $res = new \Data\Tuple\Data_Tuple_Tuple($out, $s);
        return $n > 3 ? $res(...\array_slice(\func_get_args(), 3)) : $res;
    }
    return static function ($s) use ($f, $array) {
        $out = [];
        foreach ($array as $x) {
            $t = $f($x)($s);
            $out[] = $t->value0;
            $s = $t->value1;
        }
        return new \Data\Tuple\Data_Tuple_Tuple($out, $s);
    };
};

$exports['traverseArrayImpl'] = function ($apply, $map, $pure) use (
    $_trav_array1,
    $_trav_array2,
    $_trav_array3,
    $_trav_concat2,
    $_trav_id,
    $_trav_go,
    $_trav_maybe,
    $_trav_either,
    $_trav_effect,
    $_trav_identity,
    $_trav_state,
) {
    static $lastApply1 = null;
    static $lastMap1 = null;
    static $lastPure1 = null;
    static $lastRes1 = null;
    static $lastApply2 = null;
    static $lastMap2 = null;
    static $lastPure2 = null;
    static $lastRes2 = null;
    if (
        $lastRes1 !== null &&
        $apply === $lastApply1 &&
        $map === $lastMap1 &&
        $pure === $lastPure1
    ) {
        return $lastRes1;
    }
    if (
        $lastRes2 !== null &&
        $apply === $lastApply2 &&
        $map === $lastMap2 &&
        $pure === $lastPure2
    ) {
        return $lastRes2;
    }
    // Fast path: standard Maybe Applicative (pointer identity or O(1) parametricity check).
    if (
        isset($GLOBALS['Data_Maybe_Just']) &&
        $pure === $GLOBALS['Data_Maybe_Just'] &&
        \class_exists(\Data\Maybe\Data_Maybe_Just::class, false)
    ) {
        if (
            (isset($GLOBALS['Data_Maybe_applyMaybe']) &&
                $apply === $GLOBALS['Data_Maybe_applyMaybe']->apply &&
                isset($GLOBALS['Data_Maybe_functorMaybe']) &&
                $map === $GLOBALS['Data_Maybe_functorMaybe']->map) ||
            (static function () use ($apply, $map, $_trav_id): bool {
                $n = \Data\Maybe\Data_Maybe_Nothing::$instance;
                $j1 = new \Data\Maybe\Data_Maybe_Just(1);
                $jf = new \Data\Maybe\Data_Maybe_Just($_trav_id);
                $r1 = $apply($n, $j1);
                $r2 = $apply($jf, $n);
                $r3 = $apply($jf, $j1);
                $r4 = $map($_trav_id, $n);
                $r5 = $map($_trav_id, $j1);
                return $r1 instanceof \Data\Maybe\Data_Maybe_Nothing &&
                    $r2 instanceof \Data\Maybe\Data_Maybe_Nothing &&
                    $r3 instanceof \Data\Maybe\Data_Maybe_Just &&
                    $r3->value0 === 1 &&
                    $r4 instanceof \Data\Maybe\Data_Maybe_Nothing &&
                    $r5 instanceof \Data\Maybe\Data_Maybe_Just &&
                    $r5->value0 === 1;
            })()
        ) {
            return $_trav_maybe;
        }
    }

    // Fast path: standard Either Applicative (pointer identity or O(1) parametricity check).
    if (
        isset($GLOBALS['Data_Either_Right']) &&
        $pure === $GLOBALS['Data_Either_Right'] &&
        \class_exists(\Data\Either\Data_Either_Right::class, false)
    ) {
        if (
            (isset($GLOBALS['Data_Either_applyEither']) &&
                $apply === $GLOBALS['Data_Either_applyEither']->apply &&
                isset($GLOBALS['Data_Either_functorEither']) &&
                $map === $GLOBALS['Data_Either_functorEither']->map) ||
            (static function () use ($apply, $map, $_trav_id): bool {
                $l = new \Data\Either\Data_Either_Left(0);
                $r1v = new \Data\Either\Data_Either_Right(1);
                $rf = new \Data\Either\Data_Either_Right($_trav_id);
                $a1 = $apply($l, $r1v);
                $a2 = $apply($rf, $l);
                $a3 = $apply($rf, $r1v);
                $m1 = $map($_trav_id, $l);
                $m2 = $map($_trav_id, $r1v);
                return $a1 instanceof \Data\Either\Data_Either_Left &&
                    $a1->value0 === 0 &&
                    $a2 instanceof \Data\Either\Data_Either_Left &&
                    $a2->value0 === 0 &&
                    $a3 instanceof \Data\Either\Data_Either_Right &&
                    $a3->value0 === 1 &&
                    $m1 instanceof \Data\Either\Data_Either_Left &&
                    $m1->value0 === 0 &&
                    $m2 instanceof \Data\Either\Data_Either_Right &&
                    $m2->value0 === 1;
            })()
        ) {
            return $_trav_either;
        }
    }

    // Fast path: Effect / ST Applicative.
    if (
        (isset($GLOBALS['Effect_applicativeEffect']) &&
            $pure === $GLOBALS['Effect_applicativeEffect']->pure &&
            isset($GLOBALS['Effect_applyEffect']) &&
            $apply === $GLOBALS['Effect_applyEffect']->apply &&
            isset($GLOBALS['Effect_functorEffect']) &&
            $map === $GLOBALS['Effect_functorEffect']->map) ||
        (isset($GLOBALS['Control_Monad_ST_Internal_applicativeST']) &&
            $pure === $GLOBALS['Control_Monad_ST_Internal_applicativeST']->pure &&
            isset($GLOBALS['Control_Monad_ST_Internal_applyST']) &&
            $apply === $GLOBALS['Control_Monad_ST_Internal_applyST']->apply &&
            isset($GLOBALS['Control_Monad_ST_Internal_functorST']) &&
            $map === $GLOBALS['Control_Monad_ST_Internal_functorST']->map)
    ) {
        return $_trav_effect;
    }

    // Fast path: Identity Applicative.
    if (
        isset($GLOBALS['Data_Identity_applicativeIdentity']) &&
        $pure === $GLOBALS['Data_Identity_applicativeIdentity']->pure &&
        isset($GLOBALS['Data_Identity_applyIdentity']) &&
        $apply === $GLOBALS['Data_Identity_applyIdentity']->apply &&
        isset($GLOBALS['Data_Identity_functorIdentity']) &&
        $map === $GLOBALS['Data_Identity_functorIdentity']->map
    ) {
        return $_trav_identity;
    }

    // Fast path: standard State (StateT s Identity) Applicative via O(1) parametricity probe.
    if (
        isset($GLOBALS['Control_Monad_State_Trans_StateT']) &&
        \class_exists(\Data\Tuple\Data_Tuple_Tuple::class, false)
    ) {
        $isState = false;
        try {
            $s0 = new \stdClass();
            $s1 = new \stdClass();
            $s2 = new \stdClass();
            $v1 = new \stdClass();
            $v2 = new \stdClass();
            $v3 = new \stdClass();
            $p = $pure($v1);
            if ($p instanceof \Closure) {
                $pr = $p($s0);
                if (
                    $pr instanceof \Data\Tuple\Data_Tuple_Tuple &&
                    $pr->value0 === $v1 &&
                    $pr->value1 === $s0
                ) {
                    $f1 = static function ($x) use ($v1, $v2) {
                        return $x === $v1 ? $v2 : null;
                    };
                    $f2 = static function ($x) use ($v2, $v3) {
                        return $x === $v2 ? $v3 : null;
                    };
                    $m1 = static function ($s) use ($s0, $s1, $v1) {
                        return $s === $s0 ? new \Data\Tuple\Data_Tuple_Tuple($v1, $s1) : null;
                    };
                    $mf = static function ($s) use ($s0, $s1, $f2) {
                        return $s === $s0 ? new \Data\Tuple\Data_Tuple_Tuple($f2, $s1) : null;
                    };
                    $ma = static function ($s) use ($s1, $s2, $v2) {
                        return $s === $s1 ? new \Data\Tuple\Data_Tuple_Tuple($v2, $s2) : null;
                    };
                    $mr = $map($f1, $m1);
                    $ar = $apply($mf, $ma);
                    if ($mr instanceof \Closure && $ar instanceof \Closure) {
                        $mr0 = $mr($s0);
                        $ar0 = $ar($s0);
                        $isState =
                            $mr0 instanceof \Data\Tuple\Data_Tuple_Tuple &&
                            $mr0->value0 === $v2 &&
                            $mr0->value1 === $s1 &&
                            $ar0 instanceof \Data\Tuple\Data_Tuple_Tuple &&
                            $ar0->value0 === $v3 &&
                            $ar0->value1 === $s2;
                    }
                }
            }
        } catch (\Throwable $_) {
            $isState = false;
        }
        if ($isState) {
            $lastApply2 = $lastApply1;
            $lastMap2 = $lastMap1;
            $lastPure2 = $lastPure1;
            $lastRes2 = $lastRes1;
            $lastApply1 = $apply;
            $lastMap1 = $map;
            $lastPure1 = $pure;
            $lastRes1 = $_trav_state;
            return $_trav_state;
        }
    }

    $res = static function ($f, $array = null) use (
        $apply,
        $map,
        $pure,
        $_trav_array1,
        $_trav_array2,
        $_trav_array3,
        $_trav_concat2,
        $_trav_go,
    ) {
        $run = static function ($f, $array) use (
            $apply,
            $map,
            $pure,
            $_trav_array1,
            $_trav_array2,
            $_trav_array3,
            $_trav_concat2,
            $_trav_go,
        ) {
            $n = \count($array);
            switch ($n) {
                case 0:
                    return $pure([]);
                case 1:
                    return $map($_trav_array1, $f($array[0]));
                case 2:
                    return $apply($map($_trav_array2, $f($array[0])), $f($array[1]));
                case 3:
                    return $apply(
                        $apply($map($_trav_array3, $f($array[0])), $f($array[1])),
                        $f($array[2]),
                    );
                default:
                    return $_trav_go(
                        $_trav_go,
                        0,
                        $n,
                        $array,
                        $apply,
                        $map,
                        $pure,
                        $f,
                        $_trav_array1,
                        $_trav_array2,
                        $_trav_array3,
                        $_trav_concat2,
                    );
            }
        };
        $n = \func_num_args();
        if ($n < 2) {
            return static function ($array) use ($f, $run) {
                $m = \func_num_args();
                $r = $run($f, $array);
                return $m > 1 ? $r(...\array_slice(\func_get_args(), 1)) : $r;
            };
        }
        $r = $run($f, $array);
        return $n > 2 ? $r(...\array_slice(\func_get_args(), 2)) : $r;
    };
    $lastApply2 = $lastApply1;
    $lastMap2 = $lastMap1;
    $lastPure2 = $lastPure1;
    $lastRes2 = $lastRes1;
    $lastApply1 = $apply;
    $lastMap1 = $map;
    $lastPure1 = $pure;
    $lastRes1 = $res;
    return $res;
};

return $exports;
