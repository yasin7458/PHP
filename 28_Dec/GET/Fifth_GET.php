<!DOCTYPE html>
<html>
<body>

<form>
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

if (!empty($_GET['submit'])) {

    $Pro_Pri = array(
        !empty($_GET['product1']) ? $_GET['product1'] : 0 => !empty($_GET['price1']) ? $_GET['price1'] : 0,
        !empty($_GET['product2']) ? $_GET['product2'] : 0 => !empty($_GET['price2']) ? $_GET['price2'] : 0,
        !empty($_GET['product3']) ? $_GET['product3'] : 0 => !empty($_GET['price3']) ? $_GET['price3'] : 0,
        !empty($_GET['product4']) ? $_GET['product4'] : 0 => !empty($_GET['price4']) ? $_GET['price4'] : 0,
        !empty($_GET['product5']) ? $_GET['product5'] : 0 => !empty($_GET['price5']) ? $_GET['price5'] : 0
    );

    echo "Products Name : <br>";

    foreach ($Pro_Pri as $products => $price) {
        echo $products . "<br>";
    }

}

?>

</body>
</html>