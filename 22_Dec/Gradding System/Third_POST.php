<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="POST">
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

if (!empty($_POST['submit'])) {
    $maths = !empty($_POST['maths']) ? $_POST['maths'] : 0;
    $physics = !empty($_POST['physics']) ? $_POST['physics'] : 0;
    $english = !empty($_POST['english']) ? $_POST['english'] : 0;
    $chemistry = !empty($_POST['chemistry']) ? $_POST['chemistry'] : 0;
    $computer = !empty($_POST['computer']) ? $_POST['computer'] : 0;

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
