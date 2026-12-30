<?php

$students_marks = array(
    array(98,95,96),
    array(91,94,93),
    array(87,85,89),
    array(81,90,92),
    array(93,99,82)
);

$subjects = array("Physics", "Biology", "Chemistry");

$highest_marks = $students_marks[0][0];

for ($i = 0; $i < count($students_marks); $i++) {

    for ($j = 0; $j < count($students_marks[$i]); $j++) {

        if ($students_marks[$i][$j] > $highest_marks) {

            $highest_marks = $students_marks[$i][$j];

        }

    }

}

echo "Highest Marks : " . $highest_marks;

?>