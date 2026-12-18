<!-- Ans = L * h / 2 -->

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
            <td>Enter The Lenght (L) : </td>
            <td><input type="number" name="l"></td>
        </tr>
        <tr>
            <td>Enter The Heigth (H) : </td>
            <td><input type="number" name="h"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Triangle Area"></td>
        </tr>
    </table>

    </form>

    <br>
    <br>
</body>
</html>


<?php

if (isset($_POST['submit'])) {
    $L = $_POST['l'];
    $H = $_POST['h'];

    $Ans = ($L * $H)/2;

    echo "Rectangle Area : $Ans";
}

?>