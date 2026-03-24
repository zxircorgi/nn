<?php
require('connection.php');

$id = $_GET['id'];

$get = mysqli_query($connection, "SELECT  picture FROM crudtbl WHERE UserID='$id'");
$data = mysqli_fetch_assoc($get);

$picture = $data['picture'];
$filepath = "picture/".$picture;
if(file_exists($filepath)){
    unlink($filepath);
}

$delete = mysqli_query($connection, "DELETE FROM crudtbl WHERE UserID='$id'");

header("Location: dashboard.php");
exit();
?>