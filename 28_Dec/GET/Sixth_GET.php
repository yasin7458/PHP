<!DOCTYPE html>
<html>
<body>

<form>
    <table border="2">
        <tr>
            <td>Orange Price :</td>
            <td><input type="number" name="orange"></td>
        </tr>

        <tr>
            <td>Banana Price :</td>
            <td><input type="number" name="banana"></td>
        </tr>

        <tr>
            <td>Mango Price :</td>
            <td><input type="number" name="mango"></td>
        </tr>

        <tr>
            <td>Apple Price :</td>
            <td><input type="number" name="apple"></td>
        </tr>

        <tr>
            <td>Updated Mango Price :</td>
            <td><input type="number" name="update_mango"></td>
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

    echo "<pre>";

    echo "Fruits Details : <br>";
    echo "<br>";

    $fruits = array(
        "Orange" => !empty($_GET['orange']) ? $_GET['orange'] : 0,
        "Banana" => !empty($_GET['banana']) ? $_GET['banana'] : 0,
        "Mango" => !empty($_GET['mango']) ? $_GET['mango'] : 0,
        "Apple" => !empty($_GET['apple']) ? $_GET['apple'] : 0
    );

    print_r($fruits);

    echo "<br>After Updates : <br>";
    echo "<br>";

    $fruits["Mango"] = !empty($_GET['update_mango']) ? $_GET['update_mango'] : 0;

    print_r($fruits);

}

?>

</body>
</html>