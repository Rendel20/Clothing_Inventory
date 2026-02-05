<?php 
require "config.php";

// Define the default query
$query = "SELECT b.brand, d.prod_name, d.types, d.prod_price, d.prod_do 
          FROM `deletedrecordstemp` d 
          INNER JOIN `Brands` b ON d.brandID = b.ID";

// Check if search term is provided
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    // Modify the query to include search condition
    $query .= " WHERE b.brand LIKE '%$search%' OR d.types LIKE '%$search%' OR d.prod_price LIKE '%$search%' OR d.prod_do LIKE '%$search%'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/temp.css?v=<?php echo time(); ?>"> 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- Font Awesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />  
    <title>ARCHIVE</title>
</head>
<body>
   
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

   <div class="container">
      <div class="text"><h2>ARCHIVE</h2></div>
      <div class="search">
          <!-- Add search form here if needed -->
      </div>

      <div class="btn white-btn">
          <button><a href="inventory.php">Back</a></button>
      </div>
       
   <!-- table -->
   <div class="prodTable">
      <table class="prodTable sticky-top">
         <thead>
            <tr>
               <th>Brand</th>
               <th>Product Name</th>
               <th>Types</th>
               <th>Price</th>
               <th>Date Ordered</th>                                   
            </tr> 
         </thead>
         <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
               <tr>
                  <td><?php echo $row['brand']; ?></td>
                  <td><?php echo $row['prod_name']; ?></td>
                  <td><?php echo $row['types']; ?></td>
                  <td><?php echo $row['prod_price']; ?></td>
                  <td><?php echo $row['prod_do']; ?></td>
               </tr> 
            <?php endwhile; ?>
         </tbody>
      </table>
   </div>
</body>
</html>
