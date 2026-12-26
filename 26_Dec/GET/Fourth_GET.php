
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even Marks</title>
</head>
<body>

<form>

    <table border="2">

        <tr>
            <td>Marks 1 :</td>
            <td><input type="number" name="m1"></td>
        </tr>

        <tr>
            <td>Marks 2 :</td>
            <td><input type="number" name="m2"></td>
        </tr>

        <tr>
            <td>Marks 3 :</td>
            <td><input type="number" name="m3"></td>
        </tr>

        <tr>
            <td>Marks 4 :</td>
            <td><input type="number" name="m4"></td>
        </tr>

        <tr>
            <td>Marks 5 :</td>
            <td><input type="number" name="m5"></td>
        </tr>

        <tr>
            <td>Marks 6 :</td>
            <td><input type="number" name="m6"></td>
        </tr>

        <tr>
            <td>Marks 7 :</td>
            <td><input type="number" name="m7"></td>
        </tr>

        <tr>
            <td>Marks 8 :</td>
            <td><input type="number" name="m8"></td>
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
    $marks = array(
        !empty($_GET['m1']) ? $_GET['m1'] : 0,
        !empty($_GET['m2']) ? $_GET['m2'] : 0,
        !empty($_GET['m3']) ? $_GET['m3'] : 0,
        !empty($_GET['m4']) ? $_GET['m4'] : 0,
        !empty($_GET['m5']) ? $_GET['m5'] : 0,
        !empty($_GET['m6']) ? $_GET['m6'] : 0,
        !empty($_GET['m7']) ? $_GET['m7'] : 0,
        !empty($_GET['m8']) ? $_GET['m8'] : 0,
    );

    echo 'The Even Marks Are : ';

    for ($i = 0; $i < count($marks); $i++) {
        if (($marks[$i] % 2) == 0) {
            echo $marks[$i] . '&nbsp;';
        }
    }
}

?>

</body>
</html>
