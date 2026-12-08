<?php

sscanf(
    file_get_contents('input.txt'), 
    "Seed: %s\nPassword start: %d\nPassword length: %d",
    $seed, $password_start, $password_length
);

$hash = $seed;
$b = 1;
while(strlen($hash) < ($password_start + $password_length))
{
    $hash .= strrev(substr($hash, $b - 1, $b));
    $b++;
}
echo 'Star 1: ' . substr($hash, $password_start - 1, $password_length) . PHP_EOL;

$new_start = $password_start + 100000000000000;
$star2 = '';
for($p = $new_start; $p < $new_start + $password_length; $p++) {
    $star2 .= g($p);
}
echo 'Star 2: ' . $star2 . PHP_EOL;

function g(int $n): string {
    global $hash, $seed;

    if ($n < strlen($hash)) return $hash[$n - 1];

    $m = ceil((sqrt(1 + 8 * $n) - 1) / 2);
    $pos = strlen($seed) + $m + $m * (1 + $m) / 2 - $n;
    return g($pos);
}