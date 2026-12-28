<?php
 $prix = array (8000, 5000, 15000, 3000, 12000);
 $sum = 0 ;
 $compteur = 0;
 for($i = 0 ; $i < count($prix) ; $i++){
    $sum = $sum + $prix[$i];
   if($prix[$i]>7000){
      $compteur++;
   }
 }

 echo $compteur."<br>";

echo "La somme est : " . $sum;

?>