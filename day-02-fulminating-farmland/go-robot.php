<?php

$program = trim(file_get_contents('input.txt'));
$pattern = 'roygbv';
$pos = $dist = 0;

for($i = 0; $i < strlen($program); $i++) {
    $new = strpos($pattern, $program[$i]);
    if ($new > $pos) {
        $dist += $new - $pos;
    } else {
        $dist += strlen($pattern) - ($pos - $new);
    }
    $pos = $new;
}

echo $dist . PHP_EOL;
