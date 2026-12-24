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
                <td>Choose The Number</td>
                <td>
                    <select name="choice">
                        <option value="1">Day : 1</option>
                        <option value="2">Day : 2</option>
                        <option value="3">Day : 3</option>
                        <option value="4">Day : 4</option>
                        <option value="5">Day : 5</option>
                        <option value="6">Day : 6</option>
                        <option value="7">Day : 7</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="check Day"></td>
            </tr>
        </table>

    </form>

    <?php

    if (!empty($_POST['submit'])) {
        $choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;

        switch ($choice) {
            case '1':
                echo 'Monday';
                break;
            case '2':
                echo 'Tuesday';
                break;
            case '3':
                echo 'Wednesday';
                break;
            case '4':
                echo 'Thursday';
                break;
            case '5':
                echo 'Friday';
                break;
            case '6':
                echo 'Saturday';
                break;
            case '7':
                echo 'Sunday';
                break;

            default:
                echo 'Invalid Choice';
                break;
        }
    }

    ?>
</body>
</html>
