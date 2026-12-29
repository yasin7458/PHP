
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Even Marks</title>
</head>
<body>

<form method="POST">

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

if (!empty($_POST['submit'])) {
    $marks = array(
        !empty($_POST['m1']) ? $_POST['m1'] : 0,
        !empty($_POST['m2']) ? $_POST['m2'] : 0,
        !empty($_POST['m3']) ? $_POST['m3'] : 0,
        !empty($_POST['m4']) ? $_POST['m4'] : 0,
        !empty($_POST['m5']) ? $_POST['m5'] : 0,
        !empty($_POST['m6']) ? $_POST['m6'] : 0,
        !empty($_POST['m7']) ? $_POST['m7'] : 0,
        !empty($_POST['m8']) ? $_POST['m8'] : 0,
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
