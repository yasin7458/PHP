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
            <td>Enter The Value Of A : </td>
            <td><input type="number" name="A"></td>
        </tr>

        <tr>
            <td>Enter The Value Of B : </td>
            <td><input type="number" name="B"></td>
        </tr>
        
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="Arethmetic Programme"></td>
        </tr>
        
    </table>
</form>

</body>
</html>


<?php

if (!empty($_POST['submit'])) {
    $a = !empty($_POST['A']) ? $_POST['A'] : 0;
    $b = !empty($_POST['B']) ? $_POST['B'] : 0;

    // Addition :

    $addition = $a + $b;

    // Substraction :

    $substraction = $a - $b;

    // Multiplication :

    $multiplication = $a * $b;

    // Division :

    $division = $a / $b;

    // modulus :

    $modulus = $a % $b;

    echo 'Addition : ' . $addition . '<br>';
    echo 'Substraction : ' . $substraction . '<br>';
    echo 'Multiplication : ' . $multiplication . '<br>';
    echo 'Division : ' . $division . '<br>';
    echo 'Modulus : ' . $modulus . '<br>';
}

?>
