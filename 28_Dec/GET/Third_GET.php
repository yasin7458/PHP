<!DOCTYPE html>
<html>
<body>

<form>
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

if (!empty($_GET['submit'])) {

    echo "<pre>";

    $employee_data = array(
        !empty($_GET['name1']) ? $_GET['name1'] : 0 => !empty($_GET['salary1']) ? $_GET['salary1'] : 0,
        !empty($_GET['name2']) ? $_GET['name2'] : 0 => !empty($_GET['salary2']) ? $_GET['salary2'] : 0,
        !empty($_GET['name3']) ? $_GET['name3'] : 0 => !empty($_GET['salary3']) ? $_GET['salary3'] : 0,
        !empty($_GET['name4']) ? $_GET['name4'] : 0 => !empty($_GET['salary4']) ? $_GET['salary4'] : 0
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