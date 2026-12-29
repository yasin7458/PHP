<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
        <tr>
            <td>Samsung Price :</td>
            <td><input type="number" name="samsung"></td>
        </tr>

        <tr>
            <td>Apple Price :</td>
            <td><input type="number" name="apple"></td>
        </tr>

        <tr>
            <td>Vivo Price :</td>
            <td><input type="number" name="vivo"></td>
        </tr>

        <tr>
            <td>Oppo Price :</td>
            <td><input type="number" name="oppo"></td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="submit" value="Submit">
            </td>
        </tr>
    </table>
</form>

<?php

if (!empty($_POST['submit'])) {

    $Mobile_Brands = array(
        "Samsung" => !empty($_POST['samsung']) ? $_POST['samsung'] : 0,
        "Apple" => !empty($_POST['apple']) ? $_POST['apple'] : 0,
        "Vivo" => !empty($_POST['vivo']) ? $_POST['vivo'] : 0,
        "Oppo" => !empty($_POST['oppo']) ? $_POST['oppo'] : 0
    );

    $count = 0;

    foreach ($Mobile_Brands as $brand => $price) {
        $count++;
    }

    echo "Total Elements : " . $count;

}

?>

</body>
</html>