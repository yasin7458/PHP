<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>" Floyd’s Triangle "</h1>
    
    <form method="POST">

    <table>
        <tr>
            <td>Enter The Rows Value</td>
            <td><input type="number" name="RS"></td>
            <td><input type="number" name="RE"></td>
            <td><input type="submit" name="submit" value="Check Output"></td>
        </tr>
    </table>

    </form>
    <br>
    <?php

    if (!empty($_POST['submit'])) {
        $num = 1;
        $row_start = !empty($_POST['RS']) ? $_POST['RS'] : 0;
        $row_end = !empty($_POST['RE']) ? $_POST['RE'] : 0;

        for ($i = $row_start; $i <= $row_end; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                echo $num . '&nbsp;&nbsp;';

                $num++;
            }

            echo '<br>';
        }
    }

    ?>
</body>
</html>
