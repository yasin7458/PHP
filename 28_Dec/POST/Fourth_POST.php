<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
        <tr>
            <td>Country 1 :</td>
            <td><input type="text" name="country1"></td>
        </tr>
        <tr>
            <td>Capital 1 :</td>
            <td><input type="text" name="capital1"></td>
        </tr>

        <tr>
            <td>Country 2 :</td>
            <td><input type="text" name="country2"></td>
        </tr>
        <tr>
            <td>Capital 2 :</td>
            <td><input type="text" name="capital2"></td>
        </tr>

        <tr>
            <td>Country 3 :</td>
            <td><input type="text" name="country3"></td>
        </tr>
        <tr>
            <td>Capital 3 :</td>
            <td><input type="text" name="capital3"></td>
        </tr>

        <tr>
            <td>Country 4 :</td>
            <td><input type="text" name="country4"></td>
        </tr>
        <tr>
            <td>Capital 4 :</td>
            <td><input type="text" name="capital4"></td>
        </tr>

        <tr>
            <td>Country 5 :</td>
            <td><input type="text" name="country5"></td>
        </tr>
        <tr>
            <td>Capital 5 :</td>
            <td><input type="text" name="capital5"></td>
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

    $Con_Cap = array(
        !empty($_POST['country1']) ? $_POST['country1'] : 0 => !empty($_POST['capital1']) ? $_POST['capital1'] : 0,
        !empty($_POST['country2']) ? $_POST['country2'] : 0 => !empty($_POST['capital2']) ? $_POST['capital2'] : 0,
        !empty($_POST['country3']) ? $_POST['country3'] : 0 => !empty($_POST['capital3']) ? $_POST['capital3'] : 0,
        !empty($_POST['country4']) ? $_POST['country4'] : 0 => !empty($_POST['capital4']) ? $_POST['capital4'] : 0,
        !empty($_POST['country5']) ? $_POST['country5'] : 0 => !empty($_POST['capital5']) ? $_POST['capital5'] : 0
    );

    foreach ($Con_Cap as $contry => $capital) {
        echo "Contry Name : " . $contry . "<br>";
        echo "Captal Name : " . $capital . "<br>";
    }

}

?>

</body>
</html>