<?php
session_start();

if(!isset($_SESSION['Email'])){
    header("Location: login.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['Email']; ?>! You have successfully logged in.</h1>

    <h1>Welcome, <?php echo $_SESSION['FirstName']; ?>!</h1>

    <div class="container mt-5">
        
        <form action="save_picture.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Product</label>
                <input type="text" name="Product" class="form-control"required>
            </div>
            <div class="mb-3">
                <label>picture</label>
                <input type="file" name="picture" class="form-control" required>
            </div>
            <button type="submit" name="save" class="btn btn-primary">
                Save
            </button>


        
        <dic class="card shadow p-4">
            <h4>CRUD Operations</h4>
            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>UserID</th>
                        <th>Product</th>
                        <th>picture</th>
                         <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    require('connection.php');

                    $result = mysqli_query($connection, "SELECT * FROM crudtbl");while($row = mysqli_fetch_assoc($result)) {
                                          
                    ?>
                        <tr>
                            <td><?php echo $row['UserID']; ?></td>
                            <td><?php echo $row['Product']; ?></td>
                            
                            <td>
                                <img src="Picture/<?php echo $row['Picture']; ?>" 
                                width="80" height="80" alt="Image"
                                style="object-fit: cover;">

                            </td>
                            <td>
                                <a href="delete.php?id=<?php echo $row['UserID']; ?>"
                                onclick="return confirm('Are you sure you want to delete this?')"
                                class="btn btn-danger">Delete</a>
                                
                                <a href="edit.php?id=<?php echo $row['UserID']; ?>" class="btn btn-warning">Edit</a>
                            </td>
                            <!-- end -->
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <!--TABLE -->
</body>
</html>
   
    