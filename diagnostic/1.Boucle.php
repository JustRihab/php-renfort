<?php
$prix = [8000, 5000, 15000, 3000, 12000];
$total = 0;
$counter = 0;
foreach ($prix as $p) {
    $total += $p;
    if ($p > 7000) {
        $counter++;
    }
}
echo "total des prix est : {$total}<br>";
echo "le nombre de prix qui dépassent 7000 est : {$counter}";
?>