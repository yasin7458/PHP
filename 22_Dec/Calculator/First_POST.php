<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="POST">

    <table border="2">

        <tr>
            <td>Enter The First Value [A]</td>
            <td><input type="number" name="A"></td>
        </tr>

        <tr>
            <td>Enter The Second Value [B]</td>
            <td><input type="number" name="B"></td>
        </tr>

        <tr>
            <td></td>
            <td>

            <select name="Choice">
                <option>---- Select Option ----</option>
                <option value="1">Addition</option>
                <option value="2">Subtraction</option>
                <option value="3">Multiplication</option>
                <option value="4">Division</option>
            </select>

            </td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Check Amswer"></td>
        </tr>



    </table>

</form>

</body>
</html>



<?php

if (!empty($_POST['submit'])) {

    $a = !empty($_POST['A']) ? $_POST['A'] : 0;
    $b = !empty($_POST['B']) ? $_POST['B'] : 0;
    $choice = !empty($_POST['Choice']) ? $_POST['Choice'] : 0;

    if ($choice == '1') {
        $addition = $a + $b;
        echo "Addition : $addition";
    } 
    else if ($choice == '2') {
        $subtraction = $a - $b;
        echo "Subtraction : $subtraction";
    } 
    else if ($choice == '3') {
        $multiplication = $a * $b;
        echo "Multiplication : $multiplication";
    } 
    else if ($choice == '4') {
        $division = $a / $b;
        echo "Division : $division";
    } 
    else {
        echo 'Invalid Choice';
    }
}

?>