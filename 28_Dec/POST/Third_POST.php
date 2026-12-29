<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
        <tr>
            <td>Employee 1 Name :</td>
            <td><input type="text" name="name1"></td>
        </tr>

        <tr>
            <td>Employee 1 Salary :</td>
            <td><input type="number" name="salary1"></td>
        </tr>

        <tr>
            <td>Employee 2 Name :</td>
            <td><input type="text" name="name2"></td>
        </tr>

        <tr>
            <td>Employee 2 Salary :</td>
            <td><input type="number" name="salary2"></td>
        </tr>

        <tr>
            <td>Employee 3 Name :</td>
            <td><input type="text" name="name3"></td>
        </tr>

        <tr>
            <td>Employee 3 Salary :</td>
            <td><input type="number" name="salary3"></td>
        </tr>

        <tr>
            <td>Employee 4 Name :</td>
            <td><input type="text" name="name4"></td>
        </tr>

        <tr>
            <td>Employee 4 Salary :</td>
            <td><input type="number" name="salary4"></td>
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

    $employee_data = array(
        !empty($_POST['name1']) ? $_POST['name1'] : 0 => !empty($_POST['salary1']) ? $_POST['salary1'] : 0,
        !empty($_POST['name2']) ? $_POST['name2'] : 0 => !empty($_POST['salary2']) ? $_POST['salary2'] : 0,
        !empty($_POST['name3']) ? $_POST['name3'] : 0 => !empty($_POST['salary3']) ? $_POST['salary3'] : 0,
        !empty($_POST['name4']) ? $_POST['name4'] : 0 => !empty($_POST['salary4']) ? $_POST['salary4'] : 0
    );

    foreach ($employee_data as $x => $y) {
        echo "Employee Name : " . $x;
        echo "<br>";
        echo "Employee Salary : " . $y;
        echo "<br>";
    }

}

?>

</body>
</html>