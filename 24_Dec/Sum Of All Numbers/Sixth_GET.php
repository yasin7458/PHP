<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width='device-width', initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form>
        <table border="1">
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
                <td><input type="submit" name="submit" Value="Check"></td>
            </tr>
        </table>
    </form>

    <br>

    <?php

    if (!empty($_GET['submit'])) {
        $Starting_Value = !empty($_GET['start']) ? $_GET['start'] : 0;
        $Ending_Value = !empty($_GET['end']) ? $_GET['end'] : 0;

        $sum = 0;

        for ($i = $Starting_Value; $i <= $Ending_Value; $i++) {
            $sum = $sum + $i;
        }

        echo "Sum Of The Given Set Value Is : $sum";
    }

    ?>

</body>
</html>
