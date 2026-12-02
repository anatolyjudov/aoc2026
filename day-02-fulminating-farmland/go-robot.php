<?php

$pattern = 'roygbv';
$pos = $dist = 0;

foreach(str_split(trim(file_get_contents('input.txt'))) as $c) {
    $new = strpos($pattern, $c);
    if ($new > $pos) {
        $dist += $new - $pos;
    } else {
        $dist += strlen($pattern) - ($pos - $new);
    }
    $pos = $new;
}

echo 'Star 1: ' . $dist . PHP_EOL;