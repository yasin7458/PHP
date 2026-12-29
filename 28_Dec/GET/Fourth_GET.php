<!DOCTYPE html>
<html>
<body>

<form>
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

if (!empty($_GET['submit'])) {

    $Con_Cap = array(
        !empty($_GET['country1']) ? $_GET['country1'] : 0 => !empty($_GET['capital1']) ? $_GET['capital1'] : 0,
        !empty($_GET['country2']) ? $_GET['country2'] : 0 => !empty($_GET['capital2']) ? $_GET['capital2'] : 0,
        !empty($_GET['country3']) ? $_GET['country3'] : 0 => !empty($_GET['capital3']) ? $_GET['capital3'] : 0,
        !empty($_GET['country4']) ? $_GET['country4'] : 0 => !empty($_GET['capital4']) ? $_GET['capital4'] : 0,
        !empty($_GET['country5']) ? $_GET['country5'] : 0 => !empty($_GET['capital5']) ? $_GET['capital5'] : 0
    );

    foreach ($Con_Cap as $contry => $capital) {
        echo "Contry Name : " . $contry . "<br>";
        echo "Captal Name : " . $capital . "<br>";
    }

}

?>

</body>
</html>