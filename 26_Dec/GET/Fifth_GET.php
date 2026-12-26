
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Cities</title>
</head>
<body>

<form>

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

if (!empty($_GET['submit'])) {
    $cities = array(
        !empty($_GET['c1']) ? $_GET['c1'] : 0,
        !empty($_GET['c2']) ? $_GET['c2'] : 0,
        !empty($_GET['c3']) ? $_GET['c3'] : 0,
        !empty($_GET['c4']) ? $_GET['c4'] : 0,
        !empty($_GET['c5']) ? $_GET['c5'] : 0,
    );

    echo 'The Total Cities Are Available In This Array Are : ' . count($cities);
}

?>

</body>
</html>
