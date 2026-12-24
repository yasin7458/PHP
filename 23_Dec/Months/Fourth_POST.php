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
            <td>Choose Option</td>
            <td>
                <select name="choice">
                    <option>--- Select Option ---</option>
                    <option value="1"> Month : 1 </option>
                    <option value="2"> Month : 2 </option>
                    <option value="3"> Month : 3 </option>
                    <option value="4"> Month : 4 </option>
                    <option value="5"> Month : 5 </option>
                    <option value="6"> Month : 6 </option>
                    <option value="7"> Month : 7 </option>
                    <option value="8"> Month : 8 </option>
                    <option value="9"> Month : 9 </option>
                    <option value="10"> Month : 10 </option>
                    <option value="11"> Month : 11 </option>
                    <option value="12"> Month : 12 </option>
                </select>
            </td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit" value="Check"></td>
        </tr>

        </table>

    </form>
    <br>

    <?php

    if (!empty($_POST['submit'])) {
        $choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;

        switch ($choice) {
            case '1':
                echo 'January';
                break;
            case '2':
                echo 'February';
                break;
            case '3':
                echo 'March';
                break;
            case '4':
                echo 'April';
                break;
            case '5':
                echo 'May';
                break;
            case '6':
                echo 'June';
                break;
            case '7':
                echo 'July';
                break;
            case '8':
                echo 'August';
                break;
            case '9':
                echo 'September';
                break;
            case '10':
                echo 'Octomber';
                break;
            case '11':
                echo 'November';
                break;
            case '12':
                echo 'December';
                break;

            default:
                echo 'Invalid Choice';
                break;
        }
    }

    ?>



</body>
</html>
