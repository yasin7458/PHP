
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverse Array</title>
</head>
<body>

<form method="POST">

    <table border="2">

        <tr>
            <td>Value 1 :</td>
            <td><input type="text" name="n1"></td>
        </tr>

        <tr>
            <td>Value 2 :</td>
            <td><input type="text" name="n2"></td>
        </tr>

        <tr>
            <td>Value 3 :</td>
            <td><input type="text" name="n3"></td>
        </tr>

        <tr>
            <td>Value 4 :</td>
            <td><input type="text" name="n4"></td>
        </tr>

        <tr>
            <td>Value 5 :</td>
            <td><input type="text" name="n5"></td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>

    </table>

</form>

<?php

if (!empty($_POST['submit'])) {
    $num = array(
        !empty($_POST['n1']) ? $_POST['n1'] : 0,
        !empty($_POST['n2']) ? $_POST['n2'] : 0,
        !empty($_POST['n3']) ? $_POST['n3'] : 0,
        !empty($_POST['n4']) ? $_POST['n4'] : 0,
        !empty($_POST['n5']) ? $_POST['n5'] : 0,
    );

    echo 'The Reverse Order Is : ';

    for ($i = count($num) - 1; $i >= 0; $i--) {
        echo $num[$i] . '&nbsp;';
    }
}

?>

</body>
</html>
