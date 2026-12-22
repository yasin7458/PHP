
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
        <td>Enter Principle Amount</td>
        <td><input type="number" name="Principle_Amount"></td>
    </tr>
    <tr>
        <td>Enter Number Of Year</td>
        <td><input type="number" name="Number_Of_Year"></td>
    </tr>
    <tr>
        <td>Enter Rate Of Interest</td>
        <td><input type="number" name="Rate_Of_Interest"></td>
    </tr>
    <tr>
        <td></td>
        <td><input type="submit" name="submit" value="Check Interest Range"></td>
    </tr>

    </table>

    </form>

</body>
</html>


<?php 

if(!empty($_GET['submit'])){
    
$p = !empty($_GET['Principle_Amount']) ? $_GET['Principle_Amount'] : 0;
$n = !empty($_GET['Number_Of_Year']) ? $_GET['Number_Of_Year'] : 0;
$r = !empty($_GET['Rate_Of_Interest']) ? $_GET['Rate_Of_Interest'] : 0;

$i = ($p * $n * $r) / 100;

echo "Interest : $i <br>";


if($i >= 0){
    if($i < 1000){
        echo "Low Interest";
    }
    else{
        if($i < 5000){
            echo "Medium Interest";
        }
        else{
            if($i < 10000){
                echo "High Interest";
            }
            else{
                echo "Very High Interest";
            }
        }
    }
}
else{
    echo "Invalid Interest";
}

}

?>