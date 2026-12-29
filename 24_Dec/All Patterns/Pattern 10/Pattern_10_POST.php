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
                <td>Enter The Row Value</td>
                <td><input type="number" name="num"></td>
                <td><input type="submit" name="submit" Value="Check OutPut"></td>
            </tr>
        </table>

    </form>
    <br>
    <?php

    if (!empty($_POST['submit'])) {
        $num = !empty($_POST['num']) ? $_POST['num'] : 0;

        for ($i = 1; $i <= $num; $i++) {
            for ($j = 1; $j <= $num; $j++) {
                echo "$i &nbsp;";
            }
            echo '<br>';
        }
    }

    ?>



</body>
</html>
