<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'bsis7';

$connection = mysqli_connect($host, $user, $password, $database);
//Check connection if successful or not
if (mysqli_connect_error()) {
    echo "Error: Unable to connect to  MySQL <br>";
    echo "Messsage: ".mysqli_connect_error()."<br>";
}

//remove the comment for checking connection
else{
    //echo "<center>Successfully connected!</center>";
}
?>