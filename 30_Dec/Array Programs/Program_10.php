<?php

$student = array(
    "name" => "Yasin",
    "age" => 18,
    "city" => "Rajkot"
);

$keys = array_keys($student);
$values = array_values($student);

echo "Keys : ";

print_r($keys);

echo "<br>";

echo "Values : ";

print_r($values);

?>