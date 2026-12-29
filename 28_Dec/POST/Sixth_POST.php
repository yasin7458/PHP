<!DOCTYPE html>
<html>
<body>

<form method="POST">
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

if (!empty($_POST['submit'])) {

    echo "<pre>";

    echo "Fruits Details : <br>";
    echo "<br>";

    $fruits = array(
        "Orange" => !empty($_POST['orange']) ? $_POST['orange'] : 0,
        "Banana" => !empty($_POST['banana']) ? $_POST['banana'] : 0,
        "Mango" => !empty($_POST['mango']) ? $_POST['mango'] : 0,
        "Apple" => !empty($_POST['apple']) ? $_POST['apple'] : 0
    );

    print_r($fruits);

    echo "<br>After Updates : <br>";
    echo "<br>";

    $fruits["Mango"] = !empty($_POST['update_mango']) ? $_POST['update_mango'] : 0;

    print_r($fruits);

}

?>

</body>
</html>