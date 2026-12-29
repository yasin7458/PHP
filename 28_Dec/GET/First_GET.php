<!DOCTYPE html>
<html>
<body>

<form>
    <table>
        <tr>
            <td>Name :</td>
            <td><input type="text" name="name"></td>
        </tr>

        <tr>
            <td>Age :</td>
            <td><input type="number" name="age"></td>
        </tr>

        <tr>
            <td>City :</td>
            <td><input type="text" name="city"></td>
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

    $Student_Details = array(
        "name" => !empty($_GET['name'])  ? $_GET['name'] : 0,
        "age" => !empty($_GET['age'])  ? $_GET['age'] : 0,
        "city" => !empty($_GET['city'])  ? $_GET['city'] : 0
    );

    print_r($Student_Details);
}

?>

</body>
</html>