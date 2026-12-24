<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST">

        <table border="3">

        <tr>
            <td>Enter The Number You Want To Table</td>
            <td><input type="number" name="number"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="Check"></td>
        </tr>

    </table>

    </form>

    <br>

    <?php

    if (!empty($_POST['submit'])) {
        $num = !empty($_POST['number']) ? $_POST['number'] : 0;

        for ($i = 1; $i <= 10; $i++) {
            echo "$num X $i =" . ($num * $i) . '<br>';
        }
    }

    ?>


</body>
</html>
