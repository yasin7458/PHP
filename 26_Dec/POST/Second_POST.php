
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First And Last Array Value</title>
</head>
<body>

<form method="POST">

    <table border="2">

        <tr>
            <td>Number 1 :</td>
            <td><input type="number" name="n1"></td>
        </tr>

        <tr>
            <td>Number 2 :</td>
            <td><input type="number" name="n2"></td>
        </tr>

        <tr>
            <td>Number 3 :</td>
            <td><input type="number" name="n3"></td>
        </tr>

        <tr>
            <td>Number 4 :</td>
            <td><input type="number" name="n4"></td>
        </tr>

        <tr>
            <td>Number 5 :</td>
            <td><input type="number" name="n5"></td>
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

    echo '<pre>';
    print_r($num);

    echo '<br>The First And Last Value Of This Given Array Is : ';

    echo $num[0] . '&nbsp;' . $num[4];
}

?>

</body>
</html>
