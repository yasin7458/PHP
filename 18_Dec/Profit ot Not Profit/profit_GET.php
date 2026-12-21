<?php

$product = "I-Phone 18 Pro Max";
$purchase = 175000;
$sell = 200000;

echo "Product-Name : " . $product . "<br>";
echo "Purchase-Price : " . $purchase . "<br>";
echo "Selling-Price : " . $sell . "<br>";

if($sell > $purchase){
    $profite = $sell - $purchase;
    echo "Profit" . $profite;
}
else if($purchase > $sell){
    $lose = $purchase - $sell;
    echo "Loss : " . $lose;
}else{
    echo "No Profit No Lose.";
}

?>