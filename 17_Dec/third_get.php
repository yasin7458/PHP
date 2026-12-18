<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form>

<table border="2">

<tr>
    <td>Enter The Value Of Principle Of Amount (p) : </td>
    <td><input type="text" name="principle_of_amount"></td>
</tr>

<tr>
    <td>Enter The Number Of Years (n) : </td>
    <td><input type="text" name="number_of_year"></td>
</tr>

<tr>
    <td>Enter The Rate Of Interest (r) : </td>
    <td><input type="text" name="rate_of_interest"></td>
</tr>


<tr>
    <td></td>
    <td><input type="submit" name="submit" Value="Interest"></td>
</tr>



</table>

</form>

<br>
<br>
    
</body>
</html>


<?php

if (isset($_GET['submit'])) {
    $p = isset($_GET['principle_of_amount']) ? $_GET['principle_of_amount'] : 0;
    $n = isset($_GET['number_of_year']) ? $_GET['number_of_year'] : 0;
    $r = isset($_GET['rate_of_interest']) ? $_GET['rate_of_interest'] : 0;

    $I = $p * $n * $r;

    echo "Interest Amount Is : $I";
}
?>
