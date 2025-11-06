<?php

$numbers = [2, 9, 7, 5, 8, 1, 3, 4, 6];
$target = 4;
$original = $numbers;
sort($numbers);

$low = 0;
$high = count($numbers) - 1;
$count = 0;
$found = false;

while ($low <= $high) {
    $count++;
    $mid = floor(($low + $high) / 2);

    if ($numbers[$mid] == $target) {
        $found = true;
        break;
    } elseif ($numbers[$mid] < $target) {
        $low = $mid + 1;
    } else {
        $high = $mid - 1;
    }
}

if ($found) {
    $index = array_search($target, $original);
    echo "要素{$target}は元の配列のインデックス{$index}に見つかりました\n";
    echo "探索回数: {$count}回\n";
} else {
    echo "要素{$target}は見つかりませんでした（探索回数: {$count}回）\n";
}
?>
