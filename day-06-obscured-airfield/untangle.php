<?php

$fixes = [
    1 => [47, 30],
    2 => [29, 59],
    3 => [56, 35]
];

$lines = explode(PHP_EOL, trim(file_get_contents('input.txt')));

$map = [];
foreach($lines as $line) {
    list($a, $ls) = explode('-', $line);
    foreach(explode(',', $ls) as $l) $map[$a][$l] = $map[$l][$a] = 1;
}

$corners = [];
foreach($map as $n => $o) if (count($o) < 3) $corners[] = $n;

$cd = corner_distances($corners);
arsort($cd);
echo 'Star 1: ' . key($cd) . PHP_EOL;

$map = mapping($fixes);
echo 'Star 2: ' . $map[2026][0] . PHP_EOL;

function mapping(array $fixes): array {
    global $map;

    $s = $u = [];
    $q = new \Ds\Queue();
    foreach($fixes as $id => $coords) {
        $s[$id] = [implode(',', $coords)];
        $u[$id] = implode(',', $coords);
        $q->push($id);
    }
    
    while(!$q->isEmpty()) {
        $n = $q->pop();
        $npc = [];
        foreach($s[$n] as $coords) {
            list($x, $y) = explode(',', $coords);
            foreach([[1, 0], [0, 1], [-1, 0], [0, -1]] as list($dx, $dy)) {
                $t = implode(',', [$x + $dx, $y + $dy]);
                if (in_array($t, $u)) continue;
                $npc[] = $t;
            }
        }
        $npc = array_unique($npc);

        foreach($map[$n] as $nn => $_) {
            if (!isset($s[$nn])) {
                $s[$nn] = $npc;
                $q->push($nn);
            } elseif (count($s[$nn]) > 1) {
                $ipc = array_intersect($npc, $s[$nn]);
                if (count($ipc) < count($s[$nn])) {
                    $q->push($nn);
                    $s[$nn] = $ipc;
                }
                if (count($ipc) === 1) {
                    $u[$nn] = current($ipc);
                }
            }
        }
    }

    return $s;
}

function corner_distances(array $corners): array {
    global $map;

    $s = [];
    $q = new \Ds\Queue();
    foreach($corners as $corner) {
        $s[$corner] = 0;
        $q->push([$corner, 0]);
    }
    
    while(!$q->isEmpty()) {
        list($n, $md) = $q->pop();
        foreach($map[$n] as $nn => $_) {
            $nmd = $md + 1;
            if (isset($s[$nn]) && $s[$nn] <= $nmd) continue;
            $q->push([$nn, $nmd]);
            $s[$nn] = $nmd;
        }
    }

    return $s;
}