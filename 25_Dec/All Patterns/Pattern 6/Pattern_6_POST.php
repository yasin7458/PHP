<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>"  the multiplication table from 1 to 5 "</h1>
 
    <form method="POST">
        <table border="1">
            <tr>
                <td>Enter The Values</td>
                <td><input type="number" name="RS"></td>
                <td><input type="number" name="RE"></td>
                <td><input type="submit" name="submit" value="OUTPUT"></td>
            </tr>
        </table>
    </form>
    <br>
    <?php

    if (!empty($_POST['submit'])) {
        $row_start = !empty($_POST['RS']) ? $_POST['RS'] : 0;
        $row_end = !empty($_POST['RE']) ? $_POST['RE'] : 0;

        for ($i = $row_start; $i <= $row_end; $i++) {
            for ($j = 1; $j <= 5; $j++) {
                echo ($i * $j) . '&nbsp;';
            }

            echo '<br>';
        }
    }

    ?>


</body>
</html>
