<!-- Ans = A + B -->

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
                <td></td>
                <td><input type="submit" name="submit" value="sum"></td>
            </tr>
        </table>
    </form>

    <br>
    <br>

</body>
</html>


<?php

if (isset($_GET['submit'])) {
    $A = isset($_GET['A']) ? $_GET['A'] : 0;
    $B = isset($_GET['B']) ? $_GET['B'] : 0;

    $Answer = $A + $B;

    echo "Answer Of The Given Number Is : $Answer";
}

