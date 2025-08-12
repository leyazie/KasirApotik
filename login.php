<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasirapotik";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM admin WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($row['password'] === $password) {
            // Simpan ke session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['image'] = !empty($row['image']) ? $row['image'] : 'default.jpg';

            $role = strtolower(str_replace(' ', '_', trim($row['role'])));


            // Debug
            // echo "Role dari database: '$role'<br>";

            // Redirect berdasarkan role
            if ($role === 'super_admin') {
                $_SESSION['welcome_message'] = "Selamat datang kembali, Super Admin {$_SESSION['username']}!";
                header("Location: super admin/dashboard_superadmin.php");
                exit();
            } elseif ($role === 'kasir') {
                 $_SESSION['welcome_message'] = "Halo {$_SESSION['username']}, selamat bekerja hari ini!";
                header("Location: kasir/dashboard_kasir.php");
                exit();
            } else {
                echo "<script>alert('Role \"$role\" tidak dikenali.'); window.location.href='login.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Password salah!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!'); window.location.href='login.php';</script>";
        exit();
    }
}

$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css"> <!-- Tambahkan file CSS -->
</head>

<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #ACE1AF;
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
    background-color: #355E3B;
    padding: 50px;
    margin: 150px;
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
    background-color: #ACE1AF;
}

.links {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}

.links a {
    color: #fff;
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
    color: #2c3e50;
}

button:hover {
    background-color: #ACE1AF;
}
</style>

<body>
    <div class="container">
        <div class="login-box">
            <h2>LOGIN</h2>
            <form method="POST" enctype="multipart/form-data">
                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>
                <div class="links">
                    <a href="forgotpas.php">Forgot Password</a>
                </div>

                <button type="submit" name="login">LOGIN</button>

            </form>
        </div>
    </div>
</body>
</html>
