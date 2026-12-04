<?php

$codes = explode(PHP_EOL, trim(file_get_contents('input.txt')));

$star1 = array_reduce($codes, fn($c, $i) => $c + min_instructions($i), 0);
$star2 = min_instructions(implode('', $codes));

echo 'Star 1: ' . $star1 . PHP_EOL . 'Star 2: ' . $star2 . PHP_EOL;

function min_instructions(string $code): int
{
    for($try_length = 1; $try_length <= strlen($code); $try_length++) {
        for($c = 0; $c < $try_length; $c++) {
            $set = [];
            for($i = $c; $i < strlen($code); $i = $i + $try_length) if ($code[$i] !== '?') $set[] = $code[$i];
            if (!all_equal($set)) continue 2;
        }
        break;
    }

    return $try_length;
}

function all_equal(array $colors): bool
{
    for($i = 1; $i < count($colors); $i++)
        if (($colors[$i] !== '?') && ($colors[$i] !== $colors[0])) return false;

    return true;
}