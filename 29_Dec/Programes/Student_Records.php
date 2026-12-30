<?php

$students_data = array(
    array("name"=>"Yash", "age"=>19, "city"=>"Rajkot"),
    array("name"=>"Jaks", "age"=>17, "city"=>"Bhavnagar"),
    array("name"=>"John", "age"=>18, "city"=>"Surat")
);

echo "Students Data : <br><br>";

foreach ($students_data as $key => $value) {
    foreach ($value as $key1 => $value1) {
        echo "$key1 : $value1" . "<br>";
        }
        echo "<br>";
}

?>