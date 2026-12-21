<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <table border='1'>
            <tr>
                <td>Enter The Value : </td>
                <td><input type="number" name="number"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Even-Odd"></td>
            </tr>
        </table>
    </form>
</body>
</html>

<?php

if (!empty($_POST['submit'])) {
    $num = !empty($_POST['number']) ? $_POST['number'] : 0;
    if (($num % 2) == 0) {
        echo 'Number Is Even';
    } else {
        echo 'Number Is Odd';
    }
}

?>
