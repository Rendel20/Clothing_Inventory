<<?php 
require "config.php";

// Check if search term is provided
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    
    // Call the stored procedure with the search term
    $query = "CALL SearchInventoryHome('$search')";
} else {
    // Default query if no search term is provided
    $query = "CALL DisplayInventoryHome";
}

$result = mysqli_query($conn, $query);

// Check if the query was successful
if (!$result) {
    die('Error executing the query: ' . mysqli_error($conn));
}

?>

<!-- Rest of your HTML code -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inventory.css?v=<?php echo time(); ?>"> 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- Font Awesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />  
    <title>Home</title>
</head>
<body>
   
<div class="container">
    <div class="text"><h2>RECORD LIST</h2></div>
              
<!-- Search form -->
<div class="search">
    <form action="" method="GET">
        <input type="text" id="search" name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button type="submit">Search</button>
        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
            <a href="brand_type_price.php" class="reset-btn">Reset Search</a>
        <?php endif; ?>
    </form>
</div>

<div class="temp btn white-btn">
    <button><a href="inventory.php">Admin</a></button>
</div>

<!-- table -->
<div class="prodTable">
    <table class="prodTable sticky-top">
        <thead>
            <tr>
                <th>Brand</th>
                <th>Types</th>
                <th>Price</th>
            </tr> 
        </thead>
        <tbody>
            <?php 
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['Brand']; ?></td>
                    <td><?php echo $row['Types']; ?></td>
                    <td><?php echo $row['Prod_price']; ?></td>
                </tr> 
            <?php 
                }
            } else {
                echo "<tr><td colspan='3'>No records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
