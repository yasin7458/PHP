<?php

$employee_data = array(
array(
    "id" => 1,
    "name" => "Hitedh Desai",
    "salary" => 100000 
),
array(
    "id" => 2,
    "name" => "Neha Sharma",
    "salary" => 250000
),
array(
    "id" => 3,
    "name" => "Kirtan Pokar",
    "salary" => 650000
)
);

echo "Employees Data :  <br><br>";

foreach ($employee_data as $key => $value) {
    foreach ($value as $key1 => $value1) {
        echo "$key1 : $value1 <br>";
    }
    echo "<br>";
}

?>