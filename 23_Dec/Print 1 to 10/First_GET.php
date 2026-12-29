<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form>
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
                <td><input type="submit" name="submit" value="check"></td>
            </tr>
        </table>
    </form>

    <br>

    <?php

    if (!empty($_GET['submit'])) {
        echo 'Answer : ';

        $Starting = !empty($_GET['start']) ? $_GET['start'] : 0;
        $Ending = !empty($_GET['end']) ? $_GET['end'] : 0;

        for ($i = $Starting; $i <= $Ending; $i++) {
            echo "$i &nbsp;&nbsp;";
        }
    }

    ?>

</body>
</html>
