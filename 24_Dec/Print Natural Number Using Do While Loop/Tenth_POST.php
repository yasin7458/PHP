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
                <td>Enter The Starting Point</td>
                <td><input type="number" name="start"></td>
            </tr>
            <tr>
                <td>Enter The Ending Point</td>
                <td><input type="number" name="end"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Check"></td>
            </tr>
        </table>
    </form>
    <br>
    
</body>
</html>

<?php

if (!empty($_POST['submit'])) {
    $s = !empty($_POST['start']) ? $_POST['start'] : 0;
    $e = !empty($_POST['end']) ? $_POST['end'] : 0;

    $num = $s;

    echo 'Natural Numbers : ';

    do {
        echo "$num &nbsp;&nbsp;";
        $num++;
    } while ($num <= $e);
}
