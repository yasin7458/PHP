<!--  Ans = a * a + b * b + (2 * a * b)  -->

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
        <td>Enter The Value Of (a) : </td>
        <td><input type="number" name="a"></td>
    </tr>
    <tr>
        <td>Enter The Value Of (b) : </td>
        <td><input type="number" name="b"></td>
    </tr>
    <tr>
        <td></td>
        <td><input type="submit" name="submit" value="Answer"></td>
    </tr>
</table>

</form>

<br>
<br>

</body>
</html>


<?php

if (isset($_GET['submit'])) {
    $a = isset($_GET['a']) ? $_GET['a'] : 0;
    $b = isset($_GET['b']) ? $_GET['b'] : 0;
    $ans = ($a * $a) + ($b * $b) + (2 * $a * $b);

    echo "Answer Of This Equation Is : $ans";
}
