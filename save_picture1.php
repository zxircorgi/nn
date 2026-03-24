<?php

 require('connection.php');

if (isset($_POST['save'])) {

    $Product = $_POST['Product'];
    
    $picture = $_FILES['picture']['name'];
    $tempname = $_FILES['picture']['tmp_name'];
    $folder = "picture/" .$Picture;

    move_uploaded_file($tempname, $folder);

    $squery = "INSERT INTO crudtbl (Product, picture) 
               VALUES ('$Product', '$Picture')";

    $sql = mysqli_query($connection, $squery);
    
    header("Location: dashboard.php");
    exit();

}
?>