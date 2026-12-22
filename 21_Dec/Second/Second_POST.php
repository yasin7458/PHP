<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method = "POST">

        <table border="1">
                <td>Enter The Marks [Maths]</td>
                <td><input type="number" name="ms"></td>
            </tr>
            <tr>
                <td>Enter The Marks [Physics]</td>
                <td><input type="number" name="py"></td>
            </tr>
            <tr>
                <td>Enter The Marks [Chemistry]</td>
                <td><input type="number" name="cy"></td>
            </tr>
            <tr>
                <td>Enter The Marks [English]</td>
                <td><input type="number" name="es"></td>
            </tr>
            <tr>
                <td>Enter The Marks [Computer]</td>
                <td><input type="number" name="cr"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Chek Result"></td>
            </tr>

        </table>

    </form>

</body>
</html>


<?php 

if(!empty($_POST['submit'])){
    
$maths = !empty($_POST['ms']) ? $_POST['ms'] : 0;
$physics = !empty($_POST['py']) ? $_POST['py'] : 0;
$chemistry = !empty($_POST['cy']) ? $_POST['cy'] : 0;
$english = !empty($_POST['es']) ? $_POST['es'] : 0;
$computer = !empty($_POST['cr']) ? $_POST['cr'] : 0;

$total_marks = 500;

$sum = $maths + $physics + $chemistry + $english + $computer;

$percentage = $sum / 5;

echo "Total Marks : $total_marks" . "<br>";
echo "Total Obtain : $sum / $total_marks" . "<br>";
echo "Percentage : $percentage%" . "<br>";

if($percentage >= 0){
    if($percentage < 30){
        echo "Grade : D";
    }
    else{
        if($percentage < 50){
            echo "Grade : C";
        }
        else{
            if($percentage < 70){
                echo "Grade : B";
            }
            else{
                if($percentage < 85){
                    echo "Grade : A";
                }
                else{
                    echo "Grade : A+";
                }
            }
        }
    }
}
else{
    echo "Fail";
}

}

?>
