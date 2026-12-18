<!-- Ans = 2 * 3.14 * r * r -->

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
            <td>Radius Value (r) : </td>
            <td><input type="number" name="radius"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Calculate Area"></td>
        </tr>
    </table>
</form>

<br>
<br>

</body>
</html>



<?php

if (isset($_POST['submit'])) {
    $r = $_POST['radius'];
    $answer = 2 * 3.14 * $r * $r;

    echo "Circle Area : $answer";
}

?>

