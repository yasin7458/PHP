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
                <td>Enter The Value Of [A]</td>
                <td><input type="number" name="A"></td>
            </tr>
            <tr>
                <td>Enter The Value Of [B]</td>
                <td><input type="number" name="B"></td>
            </tr>
            <tr> 
                <td>Enter Equation</td>
                <td>
                    <select name="choice">
                        <option>--- Select choice ---</option>
                        <option value="1">Addition</option>
                        <option value="2">Substraction</option>
                        <option value="3">Multiplication</option>
                        <option value="4">Division</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" Value="Check Answer"></td>
            </tr>

        </table>

    </form>
    <br>
    <br>
    
    <div style="border : 1px solid black; width :130px; color:gray; padding:15px;">
        

    <?php

    if (!empty($_POST['submit'])) {
        $a = !empty($_POST['A']) ? $_POST['A'] : 0;
        $b = !empty($_POST['B']) ? $_POST['B'] : 0;
        $choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;

        switch ($choice) {
            case '1':
                $Addition = $a + $b;
                echo "Addition : $Addition";
                break;

            case '2':
                $Subtraction = $a - $b;
                echo "Subtraction : $Subtraction";
                break;

            case '3':
                $Multiplication = $a * $b;
                echo "Multiplication : $Multiplication";
                break;

            case '4':
                $Division = (int) ($a / $b);
                echo "Division : $Division";
                break;

            default:
                echo 'Choice Is Invalid';
                break;
        }
    }

    ?>

    </div>
</body>
</html>
