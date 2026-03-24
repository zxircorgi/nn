<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #5471a3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background: #fffefe;
            padding: 30px 40px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input {
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #5a5858;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .btn-login {
            background: #2831af; 
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #45a049;
        }

        a {
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<form action="check_login.php" method="post">
    <h1>LOGIN</h1>

    <input type="text" name="Email" placeholder="Enter your Email" required />
    <input type="password" name="Password" placeholder="Enter your Password" required />

    <input type="submit" name="login" value="LOGIN" class="btn-login" />

    <a href="registration.php">Don't have an account? Register here</a>

    
</form>

</body>
</html>
<?php
require('./connection.php');

if (isset($_POST['save'])){   
$Firstname = $_POST['FN'];
$Middlename = $_POST['MN'];
$Lastname = $_POST['LN'];
$Email = $_POST['EM'];
$Password = $_POST['PW'];


$querryCreate = "INSERT INTO bsis7tbl VALUES ('UserID', '$Firstname', '$Middlename', '$Lastname', '$Email', '$Password')";
$sqlCreate = mysqli_query($connection, $querryCreate);
        
    
echo '<script>alert("Successfully Created!")align center;</script>';
}
?>



