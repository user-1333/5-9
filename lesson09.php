<?php

$a = 1116;
$b = 708;

$x = $a;
$y = $b;

while ($y != 0) {
    $r = $x % $y;    
    echo $r . "\n";   
    $x = $y;
    $y = $r;
}

echo "{$a}と{$b}の最大公約数は{$x}\n";
?>
