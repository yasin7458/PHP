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
                <td>Enter Your Height</td>
                <td><input type="number" name="height"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="check"></td>
            </tr>
        </table>
    </form>
</body>
</html>


<?php

if(!empty($_POST['submit'])){
    
$height = !empty($_POST['height']) ? $_POST['height'] : 0;

if ($height >= 10) {
    echo 'You Are Tall';
} else {
    echo 'You Are Short';
}
}
?>