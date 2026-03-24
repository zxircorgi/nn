
<?php
session_start();
require('connection.php');

if(isset($_POST['change'])){
$email = $_SESSION['Email'];

$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

// kunin current password sa database
 $result = mysqli_query($connection, "SELECT * FROM bsis7tbl WHERE Email='$email'");
 $row = mysqli_fetch_assoc($result);
 // check old password

 if($row["Password"] !== $old){
   echo "<script>alert('Old Password is incorrect'); window.location='change.password.php';</script>";
 exit();
 }

 // check confirm password
 if($new !== $confirm){
   echo "<script>alert('New Password does not match'); window.location='change.password.php';</script>";
 exit();
 }
 // update password
 mysqli_query($connection, "UPDATE bsis7tbl SET Password='$new' WHERE Email='$email'");
   echo "<script>alert('Password changed successfully'); window.location='dashboard.php';</script>";
}
?>