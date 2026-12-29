<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <table border="6">
            <tr>
                <td>Enter The Starting Point</td>
                <td><input type="number" name="start"></td>
            </tr>
            <tr>
                <td>Enter The Ending Point</td>
                <td><input type="number" name="end"></td>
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
        $s = !empty($_POST['start']) ? $_POST['start'] : 0;
        $e = !empty($_POST['end']) ? $_POST['end'] : 0;

        echo 'Divisible By 3 Numbers Are : ';

        for ($i = $s; $i <= $e; $i++) {
            if (($i % 3) == 0) {
                echo "$i, &nbsp;";
            }
        }
    }

    ?>


</body>
</html>
