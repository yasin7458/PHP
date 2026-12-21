<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <table border= '1'>
            <tr>
                <td>Enter Your Age</td>
                <td><input type="number" name="age"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" Value="Vote"></td>
            </tr>
        </table>
    </form>
</body>
</html>


<?php

if (!empty($_POST['submit'])) {
    $age = !empty($_POST['age']) ? $_POST['age'] : 0;

    if ($age >= 18) {
        echo 'Your Age Is Eligible For Voting';
    } else {
        echo 'Your Age Is Not Eligible For Voting';
    }
}

?>
