<!DOCTYPE html>
<html>
<body>

<form>
    <table border="2">
        <tr>
            <td>User 1 Name :</td>
            <td><input type="text" name="name1"></td>
        </tr>

        <tr>
            <td>User 1 Role :</td>
            <td><input type="text" name="role1"></td>
        </tr>

        <tr>
            <td>User 2 Name :</td>
            <td><input type="text" name="name2"></td>
        </tr>

        <tr>
            <td>User 2 Role :</td>
            <td><input type="text" name="role2"></td>
        </tr>

        <tr>
            <td>User 3 Name :</td>
            <td><input type="text" name="name3"></td>
        </tr>

        <tr>
            <td>User 3 Role :</td>
            <td><input type="text" name="role3"></td>
        </tr>

        <tr>
            <td>User 4 Name :</td>
            <td><input type="text" name="name4"></td>
        </tr>

        <tr>
            <td>User 4 Role :</td>
            <td><input type="text" name="role4"></td>
        </tr>

        <tr>
            <td>Search User :</td>
            <td><input type="text" name="search"></td>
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

    $Users = array(
        !empty($_GET['name1']) ? $_GET['name1'] : 0 => !empty($_GET['role1']) ? $_GET['role1'] : 0,
        !empty($_GET['name2']) ? $_GET['name2'] : 0 => !empty($_GET['role2']) ? $_GET['role2'] : 0,
        !empty($_GET['name3']) ? $_GET['name3'] : 0 => !empty($_GET['role3']) ? $_GET['role3'] : 0,
        !empty($_GET['name4']) ? $_GET['name4'] : 0 => !empty($_GET['role4']) ? $_GET['role4'] : 0
    );

    $search = !empty($_GET['search']) ? $_GET['search'] : 0;
    $found = false;

    foreach ($Users as $name => $role) {
        if ($name == $search) {
            $found = true;
        }
    }

    if ($found == true) {
        echo "Key Exists";
    }
    else {
        echo "Key Does Not Exist";
    }

}

?>

</body>
</html>