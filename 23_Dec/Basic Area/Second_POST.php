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
                <td>Enter The Value [L]</td>
                <td><input type="number" name="L"></td>
            </tr>
            <tr>
                <td>Enter The Value [H]</td>
                <td><input type="number" name="H"></td>
            </tr>
            <tr>
                <td>Enter The Value [R]</td>
                <td><input type="number" name="R"></td>
            </tr>
            <tr>
                <td>Choose Equation</td>
                <td>
                    <select name="C">
                        <option>---- Selecte Choice ----</option>
                        <option value="Rectangle_Area">Rectangle Area</option>
                        <option value="Triangle_Area">Triangle Area</option>
                        <option value="Circle_Area">Circle Area</option>
                    </select></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" Value="Check Answer"></td>
            </tr>
        
    </table>

    </form>

    <br>
    <br>

    <?php

    if (!empty($_POST['submit'])) {
        $length = !empty($_POST['L']) ? $_POST['L'] : 0;
        $heigth = !empty($_POST['H']) ? $_POST['H'] : 0;
        $radius = !empty($_POST['R']) ? $_POST['R'] : 0;
        $Choice = !empty($_POST['C']) ? $_POST['C'] : 0;

        switch ($Choice) {
            case 'Rectangle_Area':
                $R_Area = $length * $heigth;
                echo "Area Of Rectangle Is : $R_Area";
                break;
            case 'Triangle_Area':
                $T_Area = (int) (($length * $heigth) / 2);
                echo "Area Of Triangle Is : $T_Area";
                break;
            case 'Circle_Area':
                $C_Area = 3.14 * $radius * $radius;
                echo "Area Of Circle Is : $C_Area";
                break;

            default:
                echo 'Invalid Choice';
                break;
        }
    }

    ?>
</body>
</html>
