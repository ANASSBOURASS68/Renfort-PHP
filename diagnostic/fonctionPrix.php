<?php
function formatPrix($centimes){
    $convertCentimes = $centimes / 100;
 echo number_format($convertCentimes, 2);
 }
echo formatPrix(8000)." MAD";
?>