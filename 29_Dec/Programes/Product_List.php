<?php

$products_data = array(
    array(
        "name" => "I Phone 18 pro max",
        "price" => 175000,
        "quantity" => 15
    ),
    array(
        "name" => "MackBook",
        "price" => 125000,
        "quantity" =>45 
    ),
    array(
        "name" => "Rolex",
        "price" => 750000 ,
        "quantity" => 90
    )
);

echo "Products Data :- <br><br>";

foreach ($products_data as $key => $value) {
    foreach ($value as $key1 => $value1) {
        echo "$key1 : $value1<br>";
    }
    echo "<br>";
}

?>