<?php

$input = explode("\n", trim(file_get_contents('input.txt')));

foreach($input as $inv) $counts[$inv] = isset($counts[$inv]) ? ($counts[$inv] + 1) : 1;

arsort($counts);

echo 'Star 1: ' . array_product(array_slice(array_keys($counts), 0, 3)) . PHP_EOL;
echo 'Star 2: ' . array_product(array_slice(array_keys($counts), count($counts) - 3, 3)) . PHP_EOL;