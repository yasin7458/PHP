<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>"a 4 × 4 star square pattern"</h1>

    <form method="POST">
        <table border="1">
            <tr>
                <td>Enter The Value</td>
                <td><input type="number" name="end"></td>
                <td><input type="submit" value="submit" name="submit"></td>
            </tr>
        </table>
    </form>
    <br>

    <?php

    if (!empty($_POST['submit'])) {
        $starting_value = 1;
        $ending_value = !empty($_POST['end']) ? $_POST['end'] : 0;

        for ($i = $starting_value; $i <= $ending_value; $i++) {
            echo '<br>';

            for ($j = $starting_value; $j <= $ending_value; $j++) {
                echo '* ';
            }
        }
    }
    ?>

</body>
</html>
