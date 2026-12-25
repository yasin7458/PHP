<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>" a pyramid star pattern "</h1>
    <form>
        <table border="2">
            <tr>
                <td>Enter The Row Values</td>
                <td><input type="number" name="RS"></td>
                <td><input type="number" name="RE"></td>
                <td><input type="submit" name="submit" value="Check OutPut"></td>
            </tr>
        </table>
    </form>
    <br>
    <?php

    if (!empty($_GET['submit'])) {
        $row_start = !empty($_GET['RS']) ? $_GET['RS'] : 0;
        $row_end = !empty($_GET['RE']) ? $_GET['RE'] : 0;

        for ($i = $row_start; $i <= $row_end; $i++) {
            for ($s = 1; $s <= (4 - $i); $s++) {
                echo '&nbsp; &nbsp;';
            }
            for ($j = 1; $j <= $i; $j++) {
                echo '*  &nbsp;&nbsp;&nbsp;';
            }
            echo '<br>';
        }
    }

    ?>



</body>
</html>
