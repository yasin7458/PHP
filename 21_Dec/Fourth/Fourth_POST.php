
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
                <td>Enter The Value Of Unit </td>
                <td><input type="number" name="units"></td>
            </tr>

            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="check bill"></td>
            </tr>

        </table>

    </form>
</body>
</html>


<?php

if(!empty($_POST['submit'])){
    
$units = !empty($_POST['units']) ? $_POST['units'] : 0;
$price = 5;

if($units >= 0){

    if($units > 0){

        $total_amount = $units * $price;

        $interest = ($total_amount * 20) / 100;

        $pay_amount = $total_amount + $interest;

        echo "Total Units : $units" . "<br>";
        echo "Unit Price : $price" . "<br>";
        echo "Total Amount : $total_amount" . "<br>";
        echo "Interest : $interest" . "<br>";
        echo "Payable Amount : $pay_amount";

    }
    else{
        echo "No Electricity Units Used";
    }

}
else{
    echo "Invalid Units";
}
}

?>
