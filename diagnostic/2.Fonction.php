<?php
function formatPrix($centimes) {
    $prix = $centimes/100;
    return number_format($prix, 2, ',', ' ') . " MAD";
}
echo formatPrix(8000);
?>