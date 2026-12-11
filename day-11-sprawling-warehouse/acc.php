<?php

$lines = explode(PHP_EOL, trim(file_get_contents('input.txt')));

$acc = 2026;

foreach($lines as $line) {
    if (strpos($line, 'if')) {
        list($expr, $cond) = explode(' if acc ', $line);
        $v = (int)substr($cond, 2);
        if (($cond[0] === '>') && $acc <= $v) continue;
        if (($cond[0] === '<') && $acc >= $v) continue;
    } else $expr = $line;

    if (substr($expr, 6, 5) === 'acc +') 
        $acc += (int)substr($expr, 12);
    else
        $acc = (int)substr(substr($expr, 0, -6), 5) - $acc;
}

echo 'Star 1: ' . $acc . PHP_EOL;

$ranges = [[2026, 2026]];
foreach(array_reverse($lines) as $line) {

    $cond = [false, 0];
    $if_pos = strpos($line, 'if');
    if ($if_pos !== false) {
        $cond[0] = substr($line, $if_pos + 7, 1);
        $cond[1] = substr($line, $if_pos + 9);
        $line = substr($line, 0, $if_pos - 1);
    }

    $new_ranges = [];
    foreach($ranges as $range) {
        if ($cond[0] === '>') {
            if ($range[1] <= $cond[1]) {
                $new_ranges[] = $range;
            } elseif ($cond[1] >= $range[0] && $cond[1] < $range[1]) {
                $new_ranges[] = [$range[0], $cond[1]];
            }
        }
        if ($cond[0] === '<') {
            if ($range[0] >= $cond[1]) {
                $new_ranges[] = $range;
            } elseif ($cond[1] > $range[0] && $cond[1] <= $range[1]) {
                $new_ranges[] = [$cond[1], $range[1]];
            }
        }
        if (substr($line, 6, 5) === 'acc +') {
            $v = (int)substr($line, 12);
            $new_range = [$range[0] - $v, $range[1] - $v];
        } elseif (substr($line, -5) === '- acc') {
            $v = (int)substr($line, 6, -6);
            $new_range = [$v - $range[1], $v - $range[0]];
        } else {
            die('unknown operation');
        }
        if ($cond[0] === false) {
            $new_ranges[] = $new_range;
            continue;
        }
        if ($cond[0] === '>') {
            if ($new_range[0] > $cond[1]) {
                $new_ranges[] = $new_range;
            } elseif ($cond[1] < $new_range[1]) {
                $new_ranges[] = [$cond[1] + 1, $new_range[1]];
            }
        }
        if ($cond[0] === '<') {
            if ($new_range[1] < $cond[1]) {
                $new_ranges[] = $new_range;
            } elseif ($cond[1] > $new_range[0]) {
                $new_ranges[] = [$new_range[0], $cond[1] - 1];
            }
        }
    }
    usort($new_ranges, fn($a, $b) => $a[0] <=> $b[0]);
    $ranges = [];
    $current = $new_ranges[0];
    for($r = 1; $r < count($new_ranges); $r++) {
        $next = $new_ranges[$r];
        if ($next[0] > $current[1] + 1) {
            $ranges[] = $current;
            $current = $next;
            continue;
        } else {
            $current[1] = max($next[1], $current[1]);
        }
    }
    $ranges[] = $current;
}

$star2 = array_reduce($ranges, fn($c, $i) => $c + $i[1] - $i[0] + 1, 0);
echo 'Star 2: ' . $star2 . PHP_EOL;