<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inv_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if index is provided in the URL
if(isset($_GET['edit']) && !empty($_GET['edit'])) {
    // Retrieve the index value from the URL
    $indx = $_GET['edit'];
    
    // Retrieve existing data based on the index value
    $sql = "SELECT * FROM `inventory` WHERE `indx` = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $indx);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the record
        $row = $result->fetch_assoc();
    } else {
        echo "Error: Record not found.";
        exit(); // Terminate script
    }

    // Close prepared statement
    $stmt->close();
} else {
    echo "Error: Index not provided.";
    exit(); // Terminate script
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $Prod_name = $_POST['Prod_name'];
    $brandID = $_POST['Brand'];
    $Types = $_POST['Types'];
    $Prod_quantity = $_POST['Prod_quantity'];
    $Prod_QTR = $_POST['Prod_QTR'];
    $Prod_price = $_POST['Prod_price'];
    $Prod_DO = $_POST['Prod_DO'];

    // Prepare and bind parameters for update
    $stmt_update = $conn->prepare("CALL UpdateInventoryItem(?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_update->bind_param("sisiiisi", $Prod_name, $brandID, $Types, $Prod_quantity, $Prod_QTR, $Prod_price, $Prod_DO, $indx);

    // Execute the update query
    if ($stmt_update->execute()) {
        // Show success message
        echo '<script>alert("Record updated successfully."); window.location.href = "inventory.php";</script>';
        exit(); // Terminate script after displaying the message and redirection
    } else {
        echo "Error: Unable to update record.";
    }

    // Close statement
    $stmt_update->close();
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/update.css?v=<?php echo time(); ?>">
    <title>UPDATE</title>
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
        <h1>UPDATE</h1>
    </div> 
    <div class="logo1">
    
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?edit=$indx"); ?>">

        <div class="name-wel">
            <label for="Prod_name">Product Name:</label><br>
            <input type="text" id="Prod_name" name="Prod_name" value="<?php echo $row['Prod_name']; ?>" required><br>
        </div>

        <div class="name-wel">
            <label for="Brand">Brand:</label><br>
            <select id="Brand" name="Brand" required>
                <option value="">Select a brand</option>
                <?php
                // Establish connection to database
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
                    while($brandRow = $result->fetch_assoc()) {
                        $selected = ($row['brandID'] == $brandRow['id']) ? 'selected' : '';
                        echo "<option value='" . $brandRow['id'] . "' $selected>" . $brandRow['brand'] . "</option>";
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
            <label for="Types">Types:</label><br>
            <input type="text" id="Types" name="Types" value="<?php echo $row['Types']; ?>" required><br>
        </div>

        <div class="name-wel">
            <label for="Prod_quantity">Quantity:</label><br>
            <input type="number" id="Prod_quantity" name="Prod_quantity" value="<?php echo $row['Prod_quantity']; ?>" required><br>
        </div>

        <div class="name-wel">
            <label for="Prod_QTR">QTR:</label><br>
            <input type="number" id="Prod_QTR" name="Prod_QTR" value="<?php echo $row['Prod_QTR']; ?>" required><br>
        </div>

        <div class="name-wel">
            <label for="Prod_price">Price:</label><br>
            <input type="number" step="0.01" id="Prod_price" name="Prod_price" value="<?php echo $row['Prod_price']; ?>" required><br>
        </div>

        <div class="name-wel">
            <label for="Prod_DO">Date:</label><br>
            <input type="datetime-local" id="Prod_DO" name="Prod_DO" value="<?php echo date('Y-m-d\TH:i', strtotime($row['Prod_DO'])); ?>" required><br><br>
        </div>

        <div class="sub1">
            <input type="submit" value="Update">
        </div> 

    </form>
    </div>
</div>

</body>
</html>
