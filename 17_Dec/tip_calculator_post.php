
<?php

if (isset($_POST['submit'])) {

    $Bill_Amount = isset($_POST['Bill_Amount']) ? $_POST['Bill_Amount'] : 0;
    $Tax_Amount = isset($_POST['Tax_Amount']) ? $_POST['Tax_Amount'] : 0;
    $Number_Of_Persons = isset($_POST['Number_Of_Persons']) ? $_POST['Number_Of_Persons'] : 0;
    $Tip_Percentage = isset($_POST['Tip_Percentage']) ? $_POST['Tip_Percentage'] : 0;

    $Total_Amount = $Bill_Amount + $Tax_Amount;

    $Total_Tip = ($Total_Amount * $Tip_Percentage) / 100;

    if ($Number_Of_Persons > 0) {
        $Per_Persons_Tip = $Total_Tip / $Number_Of_Persons;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tip Calculator</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background-color: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        h1 {
            text-align: center;
            color: #243b55;
            margin-bottom: 30px;
            font-size: 30px;
        }

        table {
            width: 100%;
        }

        td {
            padding: 10px 0;
            font-size: 15px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
            margin-top: 5px;
        }

        input:focus, select:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 5px rgba(108, 99, 255, 0.3);
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #764ba2, #667eea);
            transform: translateY(-2px);
        }

        .result {
            background-color: #f0f2ff;
            border-left: 5px solid #6c63ff;
            padding: 20px;
            margin-top: 25px;
            border-radius: 8px;
        }

        .result h2 {
            color: #243b55;
            margin-bottom: 15px;
            text-align: center;
        }

        .result p {
            font-size: 16px;
            margin: 12px 0;
            color: #333;
            font-weight: bold;
        }

        .error {
            background-color: #ffecec;
            color: #d63031;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }

    </style>

</head>

<body>

    <div class="container">

        <h1>💰 Tip Calculator</h1>

        <form method="POST">

            <table>

                <tr>
                    <td>Total Bill Amount (₹)</td>
                </tr>

                <tr>
                    <td>
                        <input type="number" placeholder="Enter bill amount" name="Bill_Amount" required min="0">
                    </td>
                </tr>

                <tr>
                    <td>Tax Amount (₹)</td>
                </tr>

                <tr>
                    <td>
                        <input type="number" placeholder="Enter tax amount" name="Tax_Amount" required min="0">
                    </td>
                </tr>

                <tr>
                    <td>Number Of Persons</td>
                </tr>

                <tr>
                    <td>
                        <input type="number" placeholder="Enter number of persons" name="Number_Of_Persons" required min="1">
                    </td>
                </tr>

                <tr>
                    <td>Tip Percentage (%)</td>
                </tr>

                <tr>
                    <td>
                        <select name="Tip_Percentage">
                            <option value="5">5%</option>
                            <option value="10">10%</option>
                            <option value="15">15%</option>
                            <option value="20">20%</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="submit" name="submit" value="Calculate Tip">
                    </td>
                </tr>

            </table>

        </form>

        <?php

        if (isset($_POST['submit'])) {

            if ($Number_Of_Persons > 0) {

        ?>

                <div class="result">

                    <h2>Calculation Result</h2>

                    <p>Total Amount : ₹<?php echo $Total_Amount; ?></p>

                    <p>Total Tip : ₹<?php echo $Total_Tip; ?></p>

                    <p>Per Person Tip : ₹<?php echo $Per_Persons_Tip; ?></p>

                </div>

        <?php

            } else {

                echo "<div class='error'>Please Enter Valid Number Of Persons</div>";

            }

        }

        ?>

    </div>

</body>

</html>
