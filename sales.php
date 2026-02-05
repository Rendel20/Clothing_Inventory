<!DOCTYPE html>
<html>
<head>
    <title>Inventory Sales</title>
    <style>
 body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1, h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-gap: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        select,
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            grid-column: 1 / 3;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        .message {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
            padding: 10px;
            border-radius: 4px;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        .sales-records {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 20px;
        }

        .sales-records table {
            width: 100%;
            border-collapse: collapse;
        }

        .sales-records th, .sales-records td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .sales-records th {
            background-color: #f2f2f2;
        }

        .sales-records-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .sales-records-footer a {
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
        }

        .sales-records-footer a:hover {
            background-color: #0056b3;
        }
        .message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .error {
            background-color: #ffcdd2;
            color: #c62828;
        }
        .success {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Inventory Sales</h1>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
            <div>
                <label for="product">Choose a Product:</label>
                <select name="product" id="product" required>
                    <option value="">Select a Product</option>
                    <?php
                    // Connect to the database
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "inv_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Fetch the product types, brands, prices, and quantities from the inventory_with_brands view
                    $sql = "SELECT Types, Brand, Prod_price, Prod_name, Prod_quantity FROM inventory_with_brands";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row["Prod_name"] . "' data-quantity='" . $row["Prod_quantity"] . "'>" . $row["Types"] . " - " . $row["Brand"] . " - $" . $row["Prod_price"] . " (Qty: " . $row["Prod_quantity"] . ")</option>";
                        }
                    }
                    $conn->close();
                    ?>
                </select>
            </div>
            <div>
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" min="1" required oninvalid="this.setCustomValidity('The requested quantity exceeds the available product quantity.');" oninput="this.setCustomValidity('');">
            </div>
            <button type="submit" name="submit">Add to Sales</button>
        </form>

        <?php
        // Connect to the database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "inv_db";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $errorMessage = "";

        if(isset($_POST['submit'])) {
            // Get the selected product and quantity
            $product = $_POST['product'];
            $requestedQuantity = $_POST['quantity'];

            // Fetch the current quantity of the product from the inventory_with_brands view
            $sql = "SELECT Prod_quantity FROM inventory_with_brands WHERE Prod_name = '$product' LIMIT 1";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $currentQuantity = $row["Prod_quantity"];

                if ($requestedQuantity > $currentQuantity) {
                    $errorMessage = "<div class='message error'>The requested quantity exceeds the available product quantity.</div>";
                } else {
                    // Fetch the current price of the product from the inventory table
                    $sql = "SELECT Prod_price FROM inventory WHERE Prod_name = '$product' LIMIT 1";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $price = $row["Prod_price"];
                    } else {
                        $errorMessage = "<div class='message error'>Product not found in the inventory.</div>";
                    }

                    $total_amount = $price * $requestedQuantity;

                    try {
                        // Call the InsertSale stored procedure
                        $stmt = $conn->prepare("CALL InsertSale(?, ?, ?, ?)");
                        $stmt->bind_param("sddd", $product, $requestedQuantity, $price, $total_amount);
                        $stmt->execute();
                        $stmt->close();

                        // Refresh the product list in the dropdown menu
                        $sql = "SELECT Types, Brand, Prod_price, Prod_name, Prod_quantity FROM inventory_with_brands";
                        $result = $conn->query($sql);
                        ?>
                        <script>
                            // Update the product options in the dropdown menu
                            var productSelect = document.getElementById('product');
                            productSelect.innerHTML = '<option value="">Select a Product</option>';
                            <?php
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "var option = document.createElement('option');";
                                    echo "option.value = '" . $row["Prod_name"] . "';";
                                    echo "option.dataset.quantity = '" . $row["Prod_quantity"] . "';";
                                    echo "option.textContent = '" . $row["Types"] . " - " . $row["Brand"] . " - $" . $row["Prod_price"] . " (Qty: " . $row["Prod_quantity"] . ")';";
                                    echo "productSelect.add(option);";
                                }
                            }
                            ?>
                        </script>
                        <?php

                        $errorMessage = "<div class='message success'>Sale added successfully!</div>";
                    } catch (Exception $e) {
                        $errorMessage = "<div class='message error'>Error: " . $e->getMessage() . "</div>";
                    }
                }
            } else {
                $errorMessage = "<div class='message error'>Product not found in the inventory.</div>";
            }
        }

        // Retrieve sales records in descending order by id
        $stmt = $conn->prepare("SELECT * FROM salesview ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->get_result();

        $totalSales = 0;
        ?>

        <h2>Sales Records</h2>
        <?php if (!empty($errorMessage)) { echo $errorMessage; } ?>
        <div class="sales-records">
            <table>
                <thead>
                    <tr>
                        <th>Product Type</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Total Amount</th>
                        <th>Sales Date</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["Types"] . "</td>";
                            echo "<td>" . $row["brand"] . "</td>";
                            echo "<td>$" . $row["price"] . "</td>";
                            echo "<td>$" . $row["total_amount"] . "</td>";
                            echo "<td>" . $row["sales_date"] . "</td>";
                            echo "<td>" . $row["quantity"] . "</td>";
                            echo "</tr>";
                            $totalSales += $row["total_amount"];
                        }
                    } else {
                        echo "<tr><td colspan='6'>No sales records found.</td></tr>";
                    }
                    $stmt->close();
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
        <div class="sales-records-footer">
            <span>Total Sales: $<?php echo number_format($totalSales, 2); ?></span>
            <a href="inventory.php">Go to Inventory</a>
        </div>
    </div>
</body>
</html>
