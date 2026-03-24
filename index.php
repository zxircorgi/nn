<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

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
            background: #f3f7fa;
            padding: 30px 40px;
            width: 350px;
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
            border: 1px solid #2b2828;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .btn-success {
            background:  #2831af; 
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-success:hover {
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

<form action="save.php" method="post">
    <h1>REGISTRATION</h1>

    
    <input type="text" name="FN" placeholder="Enter your Firstname" required />
    <input type="text" name="MN" placeholder="Enter your Middlename" required />
    <input type="text" name="LN" placeholder="Enter your Lastname" required />
    <input type="email" name="EM" placeholder="Enter your Email" required />
    <input type="password" name="PW" placeholder="Enter your Password" required />

    <input type="submit" name="save" value="CREATE" class="btn-success" />

    <a href="login.php">Already have an account? Login here</a>
    <a href=save.php>You can log in now!</a>
</form>

</body>
</html> 
