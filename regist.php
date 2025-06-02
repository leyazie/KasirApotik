<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // Plain text password

    // Insert without image
    $sql = "INSERT INTO admin (username, email, password, image) VALUES ('$username', '$email', '$password', '')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful.'); window.location.href = 'login.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}

$conn->close();
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f5eb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 800px;
        }
        .welcome-text {
            font-size: 35px;
            font-weight: bold;
            color: #3c4a50;
            text-align: left;
            width: 50%;
            margin-right: 20px;
        }
        .login-box {
            width: 50%;
            background-color: #9aa78d;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .login-box h2 {
            color: #fff;
            margin-bottom: 20px;
        }
        .login-box label {
            display: block;
            text-align: left;
            color: #fff;
            font-weight: bold;
            margin-top: 10px;
        }
        .login-box input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 4px;
            background-color: #EDF3E9;
        }
        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .links a {
            color: #2c3e50;
            text-decoration: none;
            font-size: 12px;
        }
        button {
            width: 50%;
            padding: 10px;
            margin-top: 15px;
            background-color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="welcome-text">wELcOme to alMee</h2>
        <div class="login-box">
            <h2>Registrasi</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required>
                
                <label>Email</label>
                <input type="email" name="email" placeholder="Email" required>
                
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <div class="links">
                    <a href="forgotpas.php">Forgot Password</a>
                    <a href="login.php">Have already an account?</a>
                </div>
                
                <button type="submit" name="register">Create</button>
            </form>
        </div>
    </div>
</body>
</html>
