<?php

$students_marks = array(
    array(99, 95, 90),
    array(85, 88, 92),
    array(78, 89, 95)
);

$subjects = array("Physics", "Biology", "Chemistry");

for ($i = 0; $i < count($students_marks); $i++) {

    echo "Student " . ($i + 1) . "<br>";

    for ($j = 0; $j < count($students_marks[$i]); $j++) {

        echo $subjects[$j] . " : " . $students_marks[$i][$j] . "<br>";

    }

    echo "<br>";
}

?>