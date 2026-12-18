<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="pos">
        <table border="1">
            <tr>
                <td> Enter The Value Of Maths </td>
                <td> <input type="text" name="maths" ></td>
            </tr>
        </table>

        <table border="1">
            <tr>
                <td> Enter The Value Of Science </td>
                <td> <input type="text" name="science" ></td>
            </tr>
        </table>

        <table border="1">
            <tr>
                <td> Enter The Value Of English </td>
                <td> <input type="text" name="english" ></td>
            </tr>
        </table>

        <table border="1">
            <tr>
                <td></td>
                <td> <input type="submit" name="submit" Value="Sum & Avg"></td>
            </tr>
        </table>
    </form>

    <br>
    <br>
    
</body>
</html>

<?php

if (isset($_POST['submit'])) {
    $maths = isset($_POST['maths']) ? $_POST['maths'] : 0;
    $science = isset($_POST['science']) ? $_POST['science'] : 0;
    $english = isset($_POST['english']) ? $_POST['english'] : 0;
    $sum = $maths + $science + $english;
    $total = $sum;
    $Avg = $total / 3;

    echo "Sum Of The Given Subjects Is : $sum <br>";
    echo "Average Of The Given Subjects Is : $Avg";
}

?>
