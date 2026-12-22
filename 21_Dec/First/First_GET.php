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
            <td>Enter The First Value (A) : </td>
            <td><input type="number" name="A"></td>
        </tr>
        <tr>
            <td>Enter The Second Value (B) : </td>
            <td><input type="number" name="B"></td>
        </tr>
        <tr>
            <td>Enter The Third Value (C) : </td>
            <td><input type="number" name="C"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="check"></td>
        </tr>
    </table>

    </form>
</body>
</html>


<?php

if (!empty($_GET['submit'])) {
    $a = !empty($_GET['A']) ? $_GET['A'] : 0;
    $b = !empty($_GET['B']) ? $_GET['B'] : 0;
    $c = !empty($_GET['C']) ? $_GET['C'] : 0;

    if ($a > $b) {
        if ($a > $c) {
            echo 'A Is Maximum Number';
        } else {
            echo 'C Is Maximum Number';
        }
    } else {
        if ($b > $c) {
            echo 'B Is Maximum Number';
        } else {
            echo 'C Is Maximum Number';
        }
    }

    echo '<br>';

    if ($a < $b) {
        if ($a < $c) {
            echo 'A Is Minimum Number';
        } else {
            echo 'C Is Minimum Number';
        }
    } else {
        if ($b < $c) {
            echo 'B Is Minimum Number';
        } else {
            echo 'C Is Minimum Number';
        }
    }
}

?>