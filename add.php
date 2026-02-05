<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/add.css?v=<?php echo time(); ?>">
    <title>ADD</title>
</head>
<body>
    
<div class="nav">
    <nav>
        <ul>
            <li><a href="brand_type_price.php">HOME</a></li>     
        </ul>
    </nav>
</div>
    
<div class="form">
    <div class="text">
        <h1>ADD</h1>
    </div> 
    <div class="logo1">
        <form action="" method="post">

            <div class="name-wel">
                <label>Product Name:</label><br>
                <input type="text" name="Prod_name" required><br>
            </div>

            <div class="name-wel">
                <label>Brand:</label><br>
                <select name="Brand" required>
                    <option value="">Select a brand</option>
                    <?php
                    // Establish connection to database
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "inv_db";

                    $conn = new mysqli($servername, $username, $password, $dbname);

                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Retrieve brands from the database
                    $sql = "SELECT id, brand FROM Brands";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . $row['brand'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No brands available</option>";
                    }

                    // Close connection
                    $conn->close();
                    ?>
                </select><br>
            </div>

            <div class="name-wel">
                <label>Type:</label><br>
                <input type="text" name="Types" required><br>
            </div>

            <div class="name-wel">
                <label>Quantity:</label><br>
                <input type="number" name="Prod_quantity" required><br>
            </div>

            <div class="name-wel">
                 <label>Quantity Threshold:</label><br>
                 <input type="number" name="Prod_QTR" required><br>
            </div>

            <div class="name-wel">
                 <label>Price:</label><br>
                 <input type="number" step="0.01" name="Prod_price" required><br>
            </div>

            <div class="name-wel">
                <label>Date of Entry:</label><br>
                <input type="datetime-local" name="Prod_DO" required><br>
            </div>

            <div class="sub1">
                <input type="submit" name="update" value="ADD">
            </div>
        </form>
    </div>
</div>

<?php
if(isset($_POST['update'])) {
    // Establish connection to database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "inv_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare input parameters for the stored procedure
    $Prod_name = $_POST['Prod_name'];
    $brandId = $_POST['Brand']; // Brand ID from dropdown
    $Types = $_POST['Types'];
    $Prod_quantity = $_POST['Prod_quantity'];
    $Prod_QTR = $_POST['Prod_QTR'];
    $Prod_price = $_POST['Prod_price'];
    $Prod_DO = date('Y-m-d H:i:s', strtotime($_POST['Prod_DO'])); // Convert date input to MySQL format

    // Prepare and execute the stored procedure call
    $sql = "CALL AddInventoryItem(?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisiiis", $Prod_name, $brandId, $Types, $Prod_quantity, $Prod_QTR, $Prod_price, $Prod_DO);
    
    if ($stmt->execute()) {
        echo '<script>alert("Record added successfully."); window.location.href = "inventory.php";</script>';
    } else {
        echo '<script>alert("Error adding record.");</script>';
    }
    
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>

</body>
</html>
