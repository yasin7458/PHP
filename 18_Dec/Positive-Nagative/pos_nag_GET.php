<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form>

        <table border='1'>
            <tr>
                <td>Enter The Value : </td>
                <td><input type="number" name="a"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" Value="Check"></td>
            </tr>
        </table>

    </form>
</body>
</html>


<?php

if (!empty($_GET['submit'])) {
    $a = !empty($_GET['a']) ? $_GET['a'] : 0;

    if ($a > 0) {
        echo 'Number Is Positive';
    } else if ($a < 0) {
        echo 'Number Is Nagative';
    } else {
        echo 'Number Is Zero';
    }
}

?>