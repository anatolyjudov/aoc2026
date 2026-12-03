<?php

$lines = explode(PHP_EOL, trim(file_get_contents('input.txt')));

$X = strlen($lines[0]);
$Y = count($lines);

$star1 = $star2 = 0;

for($y = 0; $y < $Y - 1; $y++) {
    for($x = 0; $x < $X - 1; $x++) {
        $M = min($X - $x, $Y - $y);
        for($s = 1; $s < $M; $s++) {
            for($r = 0; $r < $s; $r++) {
                if ( ($lines[$y][$x + $r] !== '#')
                    || ($lines[$y + $s - $r][$x] !== '#')
                    || ($lines[$y + $s][$x + $s - $r] !== '#')
                    || ($lines[$y + $r][$x + $s] !== '#') ) continue;
                if ($r === 0) $star1++;
                $star2++;
            }
        }
    }
}

echo 'Star 1: ' . $star1 . PHP_EOL . 'Star 2: ' . $star2 . PHP_EOL;