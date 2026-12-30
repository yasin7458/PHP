<?php

$students = array(
    array('present','present','present','present','absent'),
    array('present','present','present','present','present'),
    array('absent','absent','absent','absent','present'),
    array('absent','present','present','absent','present'),
    array('present','absent','absent','absent','present')
    );

for ($i=0; $i <count($students) ; $i++) { 
    $present_count = 0;
    $absent_count = 0;

    for ($j=0; $j < count($students[$i]); $j++) { 
        if($students[$i][$j] === "present"){
            $present_count++;
        }
        if($students[$i][$j] === "absent"){
            $absent_count++;
        }
    }

    echo "<br>" . ($i + 1) . " Students Attendence <br><br>";
    echo "Present : $present_count<br>";
    echo "Absent : $absent_count<br>";
}

?>