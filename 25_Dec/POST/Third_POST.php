
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Subjects</title>
</head>
<body>

<form method="POST">

    <table border="2">

        <tr>
            <td>Subject 1 :</td>
            <td><input type="text" name="s1"></td>
        </tr>

        <tr>
            <td>Subject 2 :</td>
            <td><input type="text" name="s2"></td>
        </tr>

        <tr>
            <td>Subject 3 :</td>
            <td><input type="text" name="s3"></td>
        </tr>

        <tr>
            <td>Subject 4 :</td>
            <td><input type="text" name="s4"></td>
        </tr>

        <tr>
            <td>Subject 5 :</td>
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

if (!empty($_POST['submit'])) {
    $subjects = array(
        !empty($_POST['s1']) ? $_POST['s1'] : 0,
        !empty($_POST['s2']) ? $_POST['s2'] : 0,
        !empty($_POST['s3']) ? $_POST['s3'] : 0,
        !empty($_POST['s4']) ? $_POST['s4'] : 0,
        !empty($_POST['s5']) ? $_POST['s5'] : 0,
    );

    echo 'All Subjects Are : ';

    for ($i = 0; $i < count($subjects); $i++) {
        echo $subjects[$i] . '&nbsp;&nbsp;';
    }
}

?>

</body>
</html>
