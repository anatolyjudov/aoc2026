<?php

$program = trim(file_get_contents('input.txt'));
$pattern = 'roygbv';

foreach(count_chars($program, 1) as $byte => $c) $counts[chr($byte)] = $c;

$dist = 0;
$pos = 'r';

while($pos !== false) {
    $dist += $counts[$pos] * strlen($pattern);
    $counts[$pos] = 0;
    $lp = substr($pattern.$pattern, strpos($pattern, $pos), strlen($pattern));
    $pos = false;
    for($i = strlen($lp) - 1; $i > 0; $i--) {
        if (!isset($counts[$lp[$i]]) || ($counts[$lp[$i]] === 0)) continue;
        $pos = $lp[$i];
        $dist += $i;
        $counts[$pos]--;
        break;
    }
}

echo $dist . PHP_EOL;