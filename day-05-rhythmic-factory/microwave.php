<?php

$buttons = array_map(fn($i) => trim($i, '[]'), explode(' ', trim(file_get_contents("input.txt"))));

for($a = 0; $a < count($buttons); $a++) {
    for($b = -1; $b < count($buttons); $b++) {
        for($c = -1; $c < count($buttons); $c++) {
            $input = push_button($buttons[$a], 0);
            if ($b !== -1) $input = push_button($buttons[$b], $input);
            if ($c !== -1) $input = push_button($buttons[$c], $input);
            $numbers[] = $input;
        }
    }
}

echo 'Star 1: ' . array_sum(array_unique($numbers)) . PHP_EOL;

$seen[0] = 1;
in(0);

echo 'Star 2: ' . array_sum(array_unique(array_keys($seen))) . PHP_EOL;

function in($v) {
    global $seen, $buttons;
    foreach($buttons as $button) {
        $nv = push_button($button, $v);
        if ($nv > 9999) continue;
        if (isset($seen[$nv])) continue;
        $seen[$nv] = 1;
        in($nv);
    }
}


function push_button(string $command, int $input): int
{
    if ($command === 'bksp') {
        return intdiv($input, 10);
    }

    if ($command === 'oct') {
        return (int)decoct($input);
    }

    if (ctype_digit($command)) {
        return (int)($input . $command);
    }

    if ($command[0] === '*') {
        return $input * (int)substr($command, 1);
    }

    if ($command[0] === '/') {
        return intdiv($input, (int)substr($command, 1));
    }

    if (strpos($command, '>') !== false) {
        list($f, $t) = explode('->', $command);
        return (int)(str_replace($f, $t, (string)$input));
    }

    die('unknown command ' . $command . PHP_EOL);
}