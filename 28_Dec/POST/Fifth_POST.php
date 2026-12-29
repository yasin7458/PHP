<!DOCTYPE html>
<html>
<body>

<form method="POST">
    <table border="2">
        <tr>
            <td>Product 1 :</td>
            <td><input type="text" name="product1"></td>
        </tr>
        <tr>
            <td>Price 1 :</td>
            <td><input type="number" name="price1"></td>
        </tr>

        <tr>
            <td>Product 2 :</td>
            <td><input type="text" name="product2"></td>
        </tr>
        <tr>
            <td>Price 2 :</td>
            <td><input type="number" name="price2"></td>
        </tr>

        <tr>
            <td>Product 3 :</td>
            <td><input type="text" name="product3"></td>
        </tr>
        <tr>
            <td>Price 3 :</td>
            <td><input type="number" name="price3"></td>
        </tr>

        <tr>
            <td>Product 4 :</td>
            <td><input type="text" name="product4"></td>
        </tr>
        <tr>
            <td>Price 4 :</td>
            <td><input type="number" name="price4"></td>
        </tr>

        <tr>
            <td>Product 5 :</td>
            <td><input type="text" name="product5"></td>
        </tr>
        <tr>
            <td>Price 5 :</td>
            <td><input type="number" name="price5"></td>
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

    $Pro_Pri = array(
        !empty($_POST['product1']) ? $_POST['product1'] : 0 => !empty($_POST['price1']) ? $_POST['price1'] : 0,
        !empty($_POST['product2']) ? $_POST['product2'] : 0 => !empty($_POST['price2']) ? $_POST['price2'] : 0,
        !empty($_POST['product3']) ? $_POST['product3'] : 0 => !empty($_POST['price3']) ? $_POST['price3'] : 0,
        !empty($_POST['product4']) ? $_POST['product4'] : 0 => !empty($_POST['price4']) ? $_POST['price4'] : 0,
        !empty($_POST['product5']) ? $_POST['product5'] : 0 => !empty($_POST['price5']) ? $_POST['price5'] : 0
    );

    echo "Products Name : <br>";

    foreach ($Pro_Pri as $products => $price) {
        echo $products . "<br>";
    }

}

?>

</body>
</html>