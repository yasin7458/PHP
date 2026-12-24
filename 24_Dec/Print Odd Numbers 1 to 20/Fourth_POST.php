<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <table border="1">
            <tr>
                <td>Enter The Starting Value</td>
                <td><input type="number" name="s"></td>
            </tr>
            <tr>
                <td>Enter The Starting Value</td>
                <td><input type="number" name="e"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Check"></td>
            </tr>
        </table>
    </form>
    <br>
    <?php

    if (!empty($_POST['submit'])) {
        $starting_value = !empty($_POST['s']) ? $_POST['s'] : 0;
        $ending_value = !empty($_POST['e']) ? $_POST['e'] : 0;

        echo 'Odd Numbers Are : ';

        for ($i = $starting_value; $i <= $ending_value; $i++) {
            if (($i % 2) != 0) {
                echo "$i &nbsp; &nbsp;";
            }
        }
    }
    ?>

</body>
</html>
