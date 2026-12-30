<?php

$restaurant_menu = array(
    array("item_name"=>"Pizza", "price"=>250),
    array("item_name"=>"Burger", "price"=>120),
    array("item_name"=>"Pasta", "price"=>180),
    array("item_name"=>"Sandwich", "price"=>100),
    array("item_name"=>"Cold Coffee", "price"=>90)
);

echo "Restaurant Menu : <br><br>";

foreach ($restaurant_menu as $key => $value) {

    foreach ($value as $key1 => $value1) {

        echo "$key1 : $value1 <br>";

    }

    echo "<br>";
}

?>  