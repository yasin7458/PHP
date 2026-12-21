<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post">

    <table border="1">

        <tr>
            <td>Enter The Value [A] : </td>
            <td><input type="number" name="A"></td>
        </tr>
        <tr>
            <td>Enter The Value [B] : </td>
            <td><input type="number" name="B"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="Maximun Find"></td>
        </tr>

    </table>
    
</form>

</body>
</html>


<?php

if (!empty($_POST['submit'])) {
    $a = !empty($_POST['A']) ? $_POST['A'] : 0;
    $b = !empty($_POST['B']) ? $_POST['B'] : 0;

    if ($a > $b) {
        echo 'A Is Maximum';
    } else if($a < $b) {
        echo 'B Is Maximum';
    }else{
        echo 'Both Value Are Equal';
    }
}

?>
