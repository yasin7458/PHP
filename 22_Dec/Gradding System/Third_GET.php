<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form>
    <table border="1">
        <tr>
            <td>Enter The Marks [Maths]</td>
            <td><input type="number" name="maths"></td>
        </tr>
        <tr>
            <td>Enter The Marks [Physics]</td>
            <td><input type="number" name="physics"></td>
        </tr>
        <tr>
            <td>Enter The Marks [English]</td>
            <td><input type="number" name="english"></td>
        </tr>
        <tr>
            <td>Enter The Marks [Chemistry]</td>
            <td><input type="number" name="chemistry"></td>
        </tr>
        <tr>
            <td>Enter The Marks [Compouter]</td>
            <td><input type="number" name="computer"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="Check Result"></td>
        </tr>
    </table>
</form>

    
<?php

if (!empty($_GET['submit'])) {
    $maths = !empty($_GET['maths']) ? $_GET['maths'] : 0;
    $physics = !empty($_GET['physics']) ? $_GET['physics'] : 0;
    $english = !empty($_GET['english']) ? $_GET['english'] : 0;
    $chemistry = !empty($_GET['chemistry']) ? $_GET['chemistry'] : 0;
    $computer = !empty($_GET['computer']) ? $_GET['computer'] : 0;

    $Total_Marks = 500;
    $sum = $maths + $physics + $english + $chemistry + $computer;
    $percentage = $sum / 5;

    echo "Total Marks : $Total_Marks <br>";
    echo "Obtain Marks : $sum / $Total_Marks <br>";
    echo "Percentage : $percentage % <br>";

    if ($percentage >= 90 && $percentage <= 100) {
        echo 'Grade : A';
    } else if ($percentage >= 70 && $percentage <= 85) {
        echo 'Grade : B';
    } else if ($percentage >= 30 && $percentage <= 60) {
        echo 'Grade : C';
    } else if ($percentage >= 0 && $percentage < 30) {
        echo 'Grade : D';
    } else {
        echo 'Fail';
    }
}

?>
</body>
</html>
