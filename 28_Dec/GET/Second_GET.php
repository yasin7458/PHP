<!DOCTYPE html>
<html>
<body>

<form>
    <table border="2">
        <tr>
            <td>Maths :</td>
            <td><input type="number" name="maths"></td>
        </tr>

        <tr>
            <td>Science :</td>
            <td><input type="number" name="science"></td>
        </tr>

        <tr>
            <td>Gujarati :</td>
            <td><input type="number" name="gujarati"></td>
        </tr>

        <tr>
            <td>Hindi :</td>
            <td><input type="number" name="hindi"></td>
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

    $Subject_Marks = array(
        "Maths" => !empty($_GET['maths']) ? $_GET['maths'] : 0,
        "Science" => !empty($_GET['science']) ? $_GET['science'] : 0,
        "Gujarati" => !empty($_GET['gujarati']) ? $_GET['gujarati'] : 0,
        "Hindi" => !empty($_GET['hindi']) ? $_GET['hindi'] : 0
    );

    echo "Maths Marks : " . $Subject_Marks["Maths"];

}

?>

</body>
</html>