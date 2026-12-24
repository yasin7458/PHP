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
                <td>Enter The Starting Point</td>
                <td><input type="number" name="start"></td>
            </tr>
            <tr>
                <td>Enter The Starting Point</td>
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

        for ($i = $s; $i <= $e; $i++) {
            echo "<br> $i = " . ($i * $i);
        }
    }

    ?>
</body>
</html>
