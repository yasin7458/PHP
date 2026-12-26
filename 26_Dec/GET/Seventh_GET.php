
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Highest And Lowest</title>
</head>
<body>

<form>

    <table border="2">
    
        <tr>
            <td>Number 1 :</td>
            <td><input type="number" name="n1"></td>
        </tr>

        <tr>
            <td>Number 2 :</td>
            <td><input type="number" name="n2"></td>
        </tr>

        <tr>
            <td>Number 3 :</td>
            <td><input type="number" name="n3"></td>
        </tr>

        <tr>
            <td>Number 4 :</td>
            <td><input type="number" name="n4"></td>
        </tr>

        <tr>
            <td>Number 5 :</td>
            <td><input type="number" name="n5"></td>
        </tr>

        <tr>
            <td>Number 6 :</td>
            <td><input type="number" name="n6"></td>
        </tr>

        <tr>
            <td>Number 7 :</td>
            <td><input type="number" name="n7"></td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>

    </table>

</form>

<?php

if (!empty($_GET['submit'])) {
    $num = array(
        !empty($_GET['n1']) ? $_GET['n1'] : 0,
        !empty($_GET['n2']) ? $_GET['n2'] : 0,
        !empty($_GET['n3']) ? $_GET['n3'] : 0,
        !empty($_GET['n4']) ? $_GET['n4'] : 0,
        !empty($_GET['n5']) ? $_GET['n5'] : 0,
        !empty($_GET['n6']) ? $_GET['n6'] : 0,
        !empty($_GET['n7']) ? $_GET['n7'] : 0,
    );

    $highest = $num[0];
    $lowest = $num[0];

    for ($i = 0; $i < count($num); $i++) {
        if ($num[$i] > $highest) {
            $highest = $num[$i];
        }

        if ($num[$i] < $lowest) {
            $lowest = $num[$i];
        }
    }

    echo "Highest Value In This Array Is : $highest" . '<br>';
    echo "Lowest Value In This Array Is : $lowest";
}

?>

</body>
</html>
