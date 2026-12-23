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
            <td>Enter The Value [P]</td>
            <td><input type="number" name="P"></td>
        </tr>

        <tr>
            <td>Enter The Value [N]</td>
            <td><input type="number" name="N"></td>
        </tr>

        <tr>
            <td>Enter The Value [R]</td>
            <td><input type="number" name="R"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Check Interest"></td>
        </tr>

    </table>

</form>


<?php 

if(!empty($_POST['submit'])){

$p = !empty($_POST['P']) ? $_POST['P'] : 0;
$n = !empty($_POST['N']) ? $_POST['N'] : 0;
$r = !empty($_POST['R']) ? $_POST['R'] : 0;

$I = ($p * $n * $r) / 100;

echo "Interst : $I<br>";

if($I >= 10000 && $I <=10000000){
    echo "Very High Interest";
}
else if($I >= 7000 && $I <= 10000){
    echo "High Interest";
}
else if($I >= 4000 && $I <= 7000){
    echo "Midium Interest";
}
else if($I >= 1000 && $I <= 4000){
    echo "Low Interest";
}
else if($I >= 0 && $I <= 1000){
    echo "Smallest Interest";
}
else{
    echo "Invalide Interest";
}

}

?>
</body>
</html>