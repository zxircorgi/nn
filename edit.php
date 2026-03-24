<?php
require('connection.php');

$id = $_GET['id'];

$result = mysqli_query($connection, "SELECT * FROM crudtbl WHERE UserID='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
</head>
<body>

    <h2>Edit Product</h2>

    <form action="update.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $row['UserID']; ?>">
        <label>Product</label>
        <input type="text" name="Product" value="<?php echo $row['Product']; ?>" required><br><br>
        <br><br>
        <label>Current Picture:</label><br>
        <img src="Picture/<?php echo $row['Picture']; ?>" width="100" height="100"><br><br>
        <br><br>
        <label>New Picture</label>
        <input type="file" name="picture"><br><br>
        <br><br>
        
        <button type="submit" name="update">Update</button>
    </form>
    </body>
</html>
        