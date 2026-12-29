<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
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

if (!empty($_POST['submit'])) {

    echo "<pre>";

    $Student_Details = array(
        "name" => !empty($_POST['name'])  ? $_POST['name'] : 0,
        "age" => !empty($_POST['age'])  ? $_POST['age'] : 0,
        "city" => !empty($_POST['city'])  ? $_POST['city'] : 0
    );

    print_r($Student_Details);
}

?>

</body>
</html>