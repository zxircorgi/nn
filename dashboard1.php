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

    <a href="change.password.php">Change Password</a>
    
    

    <div class="container mt-5">
        
        <form action="save_picture.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
            </form>
                
            </form>

                <label>Product</label>
                <input type="text" name="Product" class="form-control"required>
            </div>
            <div class="mb-3">
                <label>picture</label>
                <input type="file" name="Picture" class="form-control" required>
            </div>
            <button type="submit" name="save" class="btn btn-primary">
                Save
            </button>
            
            <form method="GET" class="mb-3">
                <input type="text" name="search" placeholder="Search Product..." class="form-control">
                <br>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            

        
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

                     //$result = mysqli_query($connection, "SELECT * FROM crudtbl");while($row = mysqli_fetch_assoc($result)) {
                    
                     if(isset($_GET['search'])) {
                        $search = $_GET['search'];
                        $query = "SELECT * FROM crudtbl WHERE Product LIKE '%$search%'";
                    } else {
                        $query = "SELECT * FROM crudtbl";
                    }
                    $result = mysqli_query($connection, $query);
                    while($row = mysqli_fetch_assoc($result)) {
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