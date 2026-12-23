<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form method="POST">
        <table border="2">

        <tr>
            <td>Enter The Length</td>
            <td><input type="number" name="length"></td>
        </tr>
        <tr>
            <td>Enter The Height</td>
            <td><input type="number" name="heigth"></td>
        </tr>
        <tr>
            <td>Enter The Radius</td>
            <td><input type="number" name="radius"></td>
        </tr>
        <tr>
            <td>Enter The Length</td>
            <td>
                <select name="Choice">
                    <option>--- Select Options ---</option>
                    <option value="Rectangle">Area Of Reactangle</option>
                    <option value="Triangle">Area Of Triangle</option>
                    <option value="Circle">Area Of Circle</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="submit" Value="Check Answer"></td>
        </tr>

    </table>
</form>


</body>
</html>


<?php

if (!empty($_POST['submit'])) {

    $l = !empty($_POST['length']) ? $_POST['length'] : 0;
    $h = !empty($_POST['heigth']) ? $_POST['heigth'] : 0;
    $r = !empty($_POST['radius']) ? $_POST['radius'] : 0;
    $choice = !empty($_POST['Choice']) ? $_POST['Choice'] : 0;

    if ($choice == 'Rectangle') {
        $Rectangle_Area = $l * $h;
        echo "Area Of Rectangel Is : $Rectangle_Area";
    } else if ($choice == 'Triangle') {
        $Triangle_Area = ($l * $h) / 2;
        echo "Area Of Triangle Is : $Triangle_Area";
    } else if ($choice == 'Circle') {
        $Circle_Area = 3.14 * $r * $r;
        echo "Area Of Circle Is : $Circle_Area";
    } else {
        echo 'Invalid Choice';
    }

}

?>