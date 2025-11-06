<?php

$hanoi = [
    'A' => [3, 2, 1],
    'B' => [],
    'C' => []
];

echo "■実行前\n";
print_r($hanoi);

function hanoi($n, $from, $to, $via, &$hanoi)
{
    if ($n === 1) {
        moveDisk($from, $to, $hanoi);
    } else {
        hanoi($n - 1, $from, $via, $to, $hanoi);
        moveDisk($from, $to, $hanoi);
        hanoi($n - 1, $via, $to, $from, $hanoi);
    }
}

function moveDisk($from, $to, &$hanoi)
{
    $disk = array_pop($hanoi[$from]);
    $hanoi[$to][] = $disk;
    echo "{$from} → {$to}\n";
    print_r($hanoi);
}

hanoi(3, 'A', 'C', 'B', $hanoi);

echo "■実行後\n";
print_r($hanoi);
?>
