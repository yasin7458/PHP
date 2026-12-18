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
            <td>Add Units : </td>
            <td><input type="text" name="unit"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Insert_Data"></td>
        </tr>

    </table>

    </form>
</body>
</html>

<?php

if(isset($_POST['submit'])) {
    $unit = isset($_POST['unit']) ? $_POST['unit'] : 0;
    $rupees = 5;
    $amount = $unit * $rupees;
    $facility_amount = ($amount * 20) / 100;
    $total_amount = $amount + $facility_amount;

    echo "Per Unit $rupees Rupees. <br>";
    echo "unit : $unit <br>";
    echo "Pay Amount : $amount <br>";
    echo "Facility Amount : $facility_amount <br>";
    echo "Pay Total Amount : $total_amount";
}

?>
