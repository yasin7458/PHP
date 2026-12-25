<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>" a hollow square star pattern "</h1>
    <form method="POST">
        <table border="1">
            <tr>
                <td>Enter The Row Value</td>
                <td><input type="number" name="num"></td>
                <td><input type="submit" name="submit" value="Chek Output"></td>
            </tr>
        </table>
    </form>
    <br>
    <?php

    if (!empty($_POST['submit'])) {
        $num = !empty($_POST['num']) ? $_POST['num'] : 0;

        for ($i = 1; $i <= $num; $i++) {
            for ($j = 1; $j <= $num; $j++) {
                if ($i == 1 || $i == $num || $j == 1 || $j == $num) {
                    echo '* &nbsp;';
                } else {
                    echo '&nbsp;&nbsp;&nbsp;&nbsp;';
                }
            }

            echo '<br>';
        }
    }

    ?>



</body>
</html>
