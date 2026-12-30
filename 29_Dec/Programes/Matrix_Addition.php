<?php

$first_matrix = array(
    array(10,20),
    array(30,40)
);

echo "First Matrix Data : <br>";

for ($i=0; $i < count($first_matrix); $i++) { 
    echo "<br>";
    for ($j=0; $j < count($first_matrix[$i]) ; $j++) { 
        echo $first_matrix[$i][$j]. "&nbsp;";
    }
}

echo "<br><br>";

$second_matrix = array(
    array(50,60),
    array(70,80)
);

echo "Second Matrix Data : <br>";

for ($i=0; $i < count($second_matrix); $i++) { 
    echo "<br>";
    for ($j=0; $j < count($second_matrix[$i]) ; $j++) { 
        echo $second_matrix[$i][$j]. "&nbsp;";
    }
}

echo "<br><br>Addition First_Matrix And Second_Matrix Data : <br>";

$result = array();

echo "<br>";

for ($i = 0; $i < count($first_matrix); $i++) {

    for ($j = 0; $j < count($first_matrix[$i]); $j++) {

        $result[$i][$j] = $first_matrix[$i][$j] + $second_matrix[$i][$j];

        echo $result[$i][$j] . "&nbsp;";

    }

    echo "<br>";
}


?>