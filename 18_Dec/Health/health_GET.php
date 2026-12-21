<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form>
        <table border="1">
        <tr>
            <td> Enter Your Weight </td>
            <td><input type="number" name="health"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="check"></td>
        </tr>
        </table>
    </form>    
</body>
</html>


<?php

if(!empty($_GET['submit'])){
    
$weight = !empty($_GET['health']) ? $_GET['health'] : 0;

if ($weight >= 50) {
    echo 'You Are Healthy !';
} else {
    echo 'You Are Not Healthy';
}
}

?>

