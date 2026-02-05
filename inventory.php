<?php 
require "config.php";

// Start the session (if not started already)
session_start();

// Define the default query to use the view
$query = "SELECT * FROM `inventory_with_brands`";

// Check if search term is provided
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    // Modify the query to include search condition on the view
    $query = "SELECT * FROM `inventory_with_brands` WHERE Prod_name LIKE '%$search%' OR Types LIKE '%$search%' OR Brand LIKE '%$search%'";
}

$result = mysqli_query($conn, $query);

// Delete
if (isset($_GET['delete'])){
    $id = (int) $_GET['delete']; // Cast the parameter to an integer

    // Start a transaction
    mysqli_begin_transaction($conn);

    // Call the DeleteInventoryItem procedure
    $stmt = $conn->prepare("CALL DeleteInventoryItem(?)");
    $stmt->bind_param("i", $id);

    // Execute the prepared statement
    if ($stmt->execute()) {
        // Commit the transaction
        mysqli_commit($conn);
        
        // Redirect after successful deletion
        header('location: inventory.php');
        exit(); // Terminate script after redirection
    } else {
        // Rollback the transaction if an error occurs
        mysqli_rollback($conn);
        
        // Store error message in session
        $_SESSION['error'] = "Error: Unable to delete record.";
        
        // Redirect back to inventory page
        header('location: inventory.php');
        exit(); // Terminate script after redirection
    }
}

// Check for any error message stored in session
if (isset($_SESSION['error'])) {
    echo $_SESSION['error'];
    unset($_SESSION['error']); // Clear the error message from session
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/inventory.css?v=<?php echo time(); ?>"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />  
    <title>Admin</title>
</head>
<body>
   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

   <div class="container">
      <div class="text"><h2>ADMIN RECORD LIST</h2></div>
      <div class="search">
        <form action="" method="GET">
            <input type="text" id="search" name="search" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button type="submit">Search</button>
            <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                <a href="inventory.php" class="reset-btn">Reset Search</a>
            <?php endif; ?>
        </form>
      </div>

      <div class="btn white-btn">
          <button><a href="add.php">ADD RECORD</a></button>
      </div>

      <div class="btn white-btn">
          <button><a href="temp.php">ARCHIVE</a></button>
      </div>

<div class="btn white-btn">
    <button><a href="add_brand.php">ADD BRAND</a></button>
</div>


      <div class=" btn white-btn">
          <button><a href="brand_type_price.php">HOME</a></button>
      </div>

      <div class=" btn white-btn">
          <button><a href="sales.php">RECORD SALES</a></button>
      </div>
              
   <!-- table -->
   <div class="prodTable">

      <table class="prodTable sticky-top">
         <thead>
            <tr>
               <th>Product Name</th>
               <th>Brand</th>
               <th>Types</th>
               <th>Quantity</th>
               <th>QTR</th>
               <th>Reorder</th>
               <th>Price</th>
               <th>Prev Price</th>
               <th>Date Order</th>
               <th>Edit</th>
               <th>Delete</th>                                 
            </tr> 
         </thead>
         <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
               <tr>
                  <td><?php echo $row['Prod_name']; ?></td>
                  <td><?php echo $row['Brand']; ?></td>
                  <td><?php echo $row['Types']; ?></td>
                  <td><?php echo $row['Prod_quantity']; ?></td>
                  <td><?php echo $row['Prod_QTR']; ?></td>
                  <td style="color: <?php echo $row['Prod_Reorder'] == 1 ? 'red' : 'green'; ?>">
                     <?php echo $row['Prod_Reorder'] == 1 ? 'Reorder' : 'No'; ?>
                  </td>
                  <td><?php echo $row['Prod_price']; ?></td>
                  <td><?php echo $row['Prod_prevPrice']; ?></td>
                  <td><?php echo $row['Prod_DO']; ?></td>
                  <td><a class="edit-button" href="update.php?edit=<?php echo $row['indx']; ?>"><i class="fas fa-pen"></i></a></td>
                  <td>
                      <a class="delete-button" href="javascript:void(0);" onclick="confirmDelete(<?php echo $row['indx']; ?>);"><i class="fas fa-trash"></i></a>
                  </td>
               </tr> 
            <?php endwhile; ?>
         </tbody>
      </table>
   </div>

<script>
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this record?")) {
            window.location.href = "inventory.php?delete=" + id;
        }
    }
</script>

</body>
</html>
