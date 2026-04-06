<?php
require_once __DIR__ . '/Utils.php';

class SAW {
    public static function normalize(array $matrix, array $types) {
        // $matrix: [alt_id => [crit_id => value]]
        // $types: [crit_id => 'benefit'|'cost']
        $norm = [];
        // compute max/min per criterion
        $perCrit = [];
        foreach ($matrix as $alt_id => $row) {
            foreach ($row as $c_id => $val) {
                if (!isset($perCrit[$c_id])) $perCrit[$c_id] = ['min'=>INF, 'max'=>-INF];
                $perCrit[$c_id]['min'] = min($perCrit[$c_id]['min'], $val);
                $perCrit[$c_id]['max'] = max($perCrit[$c_id]['max'], $val);
            }
        }
        foreach ($matrix as $alt_id => $row) {
            $norm[$alt_id] = [];
            foreach ($perCrit as $c_id => $mm) {
                $val = isset($row[$c_id]) ? $row[$c_id] : null;
                if ($val === null) { $norm[$alt_id][$c_id] = 0; continue; }
                $type = $types[$c_id] ?? 'benefit';
                if ($type === 'benefit') {
                    $den = ($mm['max'] > 0) ? $mm['max'] : 1;
                    $norm[$alt_id][$c_id] = $val / $den;
                } else { // cost
                    $num = ($mm['min'] > 0) ? $mm['min'] : 1;
                    $norm[$alt_id][$c_id] = $num / max($val, 1e-12);
                }
            }
        }
        return $norm;
    }

    public static function rank(array $matrix, array $weights, array $types) {
        $norm = self::normalize($matrix, $types);
        // ensure weights normalized by crit ids intersection
        $sumW = 0.0; foreach ($weights as $w) $sumW += $w;
        if ($sumW <= 0) {
            $n = max(1, count($weights));
            foreach ($weights as $k=>$v) $weights[$k] = 1.0/$n;
        } else {
            foreach ($weights as $k=>$v) $weights[$k] = $v/$sumW;
        }
        $scores = [];
        foreach ($norm as $alt_id => $row) {
            $s = 0.0;
            foreach ($row as $c_id => $r) {
                $w = $weights[$c_id] ?? 0;
                $s += $w * $r;
            }
            $scores[$alt_id] = $s;
        }
        arsort($scores);
        return ['normalized'=>$norm, 'scores'=>$scores];
    }
}
