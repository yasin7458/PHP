
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Array</title>
</head>
<body>

<form>

    <table border="2">

        <tr>
            <td>Student 1 :</td>
            <td><input type="text" name="s1"></td>
        </tr>

        <tr>
            <td>Student 2 :</td>
            <td><input type="text" name="s2"></td>
        </tr>

        <tr>
            <td>Student 3 :</td>
            <td><input type="text" name="s3"></td>
        </tr>

        <tr>
            <td>Student 4 :</td>
            <td><input type="text" name="s4"></td>
        </tr>

        <tr>
            <td>Student 5 :</td>
            <td><input type="text" name="s5"></td>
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
    $students = array(
        !empty($_GET['s1']) ? $_GET['s1'] : 0,
        !empty($_GET['s2']) ? $_GET['s2'] : 0,
        !empty($_GET['s3']) ? $_GET['s3'] : 0,
        !empty($_GET['s4']) ? $_GET['s4'] : 0,
        !empty($_GET['s5']) ? $_GET['s5'] : 0,
    );

    echo 'All Students : <br>';

    echo '<pre>';
    print_r($students);
}

?>

</body>
</html>
