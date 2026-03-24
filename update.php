<?php
require('connection.php');

if (isset($_POST['update'])) {

$id = $_POST['id'];
$Product = $_POST['Product'];

$get = mysqli_query($connection, "SELECT picture FROM crudtbl WHERE UserID='$id'");
$data = mysqli_fetch_assoc($get);

$old_picture = $data['picture'];

if($_FILES['picture']['name'] != "") {
    $new_picture = $_FILES['picture']['name'];
    $tempname = $_FILES['picture']['tmp_name'];
    $folder = "picture/" .$new_picture;

    move_uploaded_file($tempname, $folder);

    $oldpath = "picture/".$old_picture;

    if(file_exists($oldpath)){
        unlink($oldpath);
    }
    
$query = "UPDATE crudtbl
          SET Product='$Product', picture='$new_picture'
           WHERE UserID='$id'";
} else {
    $query = "UPDATE crudtbl
    SET Product='$Product' 
    WHERE UserID='$id'";
}

mysqli_query($connection, $query);

header("Location: dashboard.php");
exit();

}
