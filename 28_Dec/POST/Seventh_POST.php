<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
        <tr>
            <td>Sujal Grade :</td>
            <td><input type="number" name="sujal"></td>
        </tr>

        <tr>
            <td>Rahul Grade :</td>
            <td><input type="number" name="rahul"></td>
        </tr>

        <tr>
            <td>Amit Grade :</td>
            <td><input type="number" name="amit"></td>
        </tr>

        <tr>
            <td>Raj Grade :</td>
            <td><input type="number" name="raj"></td>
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

    $Student_Grades = array(
        "Sujal" => !empty($_POST['sujal']) ? $_POST['sujal'] : 0,
        "Rahul" => !empty($_POST['rahul']) ? $_POST['rahul'] : 0,
        "Amit" => !empty($_POST['amit']) ? $_POST['amit'] : 0,
        "Raj" => !empty($_POST['raj']) ? $_POST['raj'] : 0
    );

    $Highest_Grade = 0;

    foreach ($Student_Grades as $name => $grade) {
        if ($grade > $Highest_Grade) {
            $Highest_Grade = $grade;
        }
    }

    echo "Highest Grade : " . $Highest_Grade;

}

?>

</body>
</html>