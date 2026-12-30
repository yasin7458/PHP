<?php

$city_temprature = array(
    array(
        "city" => "Rajkot",
        "day_temprature" => 6 . "&nbsp;" . "°C" ,
        "night_temprature" => 15  . "&nbsp;" . "°C" 
    ),
    array(
        "city" => "Ahmedabada",
        "day_temprature" =>  8  . "&nbsp;" . "°C" ,
        "night_temprature" => 6  . "&nbsp;" . "°C" 
    ),
    array(
        "city" => "Bhavnagar",
        "day_temprature" => 10  . "&nbsp;" . "°C" ,
        "night_temprature" => 14  . "&nbsp;" . "°C" 
    ),
    array(
        "city" => "Babara",
        "day_temprature" => 13  . "&nbsp;" . "°C" ,
        "night_temprature" => 19  . "&nbsp;" . "°C" 
    ),
    array(
        "city" => "Chotila",
        "day_temprature" => 9  . "&nbsp;" . "°C"  ,
        "night_temprature" => 12  . "&nbsp;" . "°C" 
    )
);

echo "Some Cities Day And Night Tempratures : <br><br>";

foreach ($city_temprature as $key => $value) {
    foreach ($value as $key1 => $value1) {
        echo "$key1 : $value1 <br>";
    }
    echo "<br>";
}

?>