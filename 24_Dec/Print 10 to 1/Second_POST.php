<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">

    <table border="2">

        <tr>
            <td>Enter The Starting Value</td>
            <td><input type="number" name="start"></td>
        </tr>
        <tr>
            <td>Enter The Ending Value</td>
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
        $Starting_Value = !empty($_POST['start']) ? $_POST['start'] : 0;
        $Ending_Value = !empty($_POST['end']) ? $_POST['end'] : 0;

        echo 'Answer : ';

        for ($i = $Starting_Value; $i >= $Ending_Value; $i--) {
            echo " $i &nbsp; &nbsp;";
        }
    }

    ?>
</body>
</html>
