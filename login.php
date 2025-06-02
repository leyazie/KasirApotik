
<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kasir";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);  // Ambil password dari form

    // Ambil data admin berdasarkan email
    $sql = "SELECT * FROM admin WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Cek password yang dimasukkan (plaintext)
        if ($row['password'] === $password) {
            // Simpan data admin ke session
            // Simpan data admin ke session
            // Simpan data admin ke session
            // Simpan data admin ke session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // Pastikan kolom 'image' ada di database
            if (!empty($row['image'])) {
                $_SESSION['image'] = $row['image'];
            } else {
                $_SESSION['image'] = 'default.jpg'; // Tambahkan default gambar
            }



            // Update status admin yang login menjadi 'Aktif'
            $admin_id = $_SESSION['user_id'];
            $conn->query("UPDATE admin SET status='Aktif' WHERE id='$admin_id'");

            // Set status admin lain menjadi 'Tidak Aktif'
            $conn->query("UPDATE admin SET status='Tidak Aktif' WHERE id != '$admin_id'");

            // Redirect ke halaman dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid email or password.'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Email not found.'); window.location.href='login.php';</script>";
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
    color: #2c3e50;
}

button:hover {
    background-color: #e0e0e0;
}
</style>

<body>
    <div class="container">
        <h2 class="welcome-text">wELcOme to CrispJoy</h2>
        <div class="login-box">
            <h2>LOGIN</h2>
            <form method="POST" enctype="multipart/form-data">
                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" required>
                <div class="links">
                    <a href="forgotpas.php">Forgot Password</a>
                    <a href="regist.php">Create Account</a>
                </div>

                <button type="submit" name="login" onclick="window.location.href='dashboard.php';">LOGIN</button>
            </form>
        </div>
    </div>
</body>
</html>
```
