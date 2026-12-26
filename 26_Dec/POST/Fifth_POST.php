
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Cities</title>
</head>
<body>

<form method="POST">

    <table border="2">

        <tr>
            <td>City 1 :</td>
            <td><input type="text" name="c1"></td>
        </tr>

        <tr>
            <td>City 2 :</td>
            <td><input type="text" name="c2"></td>
        </tr>

        <tr>
            <td>City 3 :</td>
            <td><input type="text" name="c3"></td>
        </tr>

        <tr>
            <td>City 4 :</td>
            <td><input type="text" name="c4"></td>
        </tr>

        <tr>
            <td>City 5 :</td>
            <td><input type="text" name="c5"></td>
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
    $cities = array(
        !empty($_POST['c1']) ? $_POST['c1'] : 0,
        !empty($_POST['c2']) ? $_POST['c2'] : 0,
        !empty($_POST['c3']) ? $_POST['c3'] : 0,
        !empty($_POST['c4']) ? $_POST['c4'] : 0,
        !empty($_POST['c5']) ? $_POST['c5'] : 0,
    );

    echo 'The Total Cities Are Available In This Array Are : ' . count($cities);
}

?>

</body>
</html>
