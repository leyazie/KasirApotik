<?php
session_start();
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Koneksi ke database
$conn = new mysqli('localhost', 'root', '', 'kasirapotik');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $result = $conn->query("SELECT * FROM admin WHERE email = '$email'");
    
    if ($result->num_rows > 0) {
        // Buat password baru
        $newPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);

        // Update password ke database (plain text — bisa diganti hash)
        $conn->query("UPDATE admin SET password='$newPassword' WHERE email='$email'");

        // Kirim email
        $subject = "Password Baru Akun BettyCare";
        $message = "
            <p>Password baru Anda: <strong>$newPassword</strong></p>
            <p>Silakan login di <a href='http://localhost/Kasirapotik/login.php'>halaman login</a> dan segera ganti password Anda.</p>
        ";

        $mail = new PHPMailer(true);
        try {
            // Konfigurasi SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'leyezziesa@gmail.com'; // Ganti dengan email kamu
            $mail->Password   = 'awnbqkwcvyajruef';      // Gunakan App Password tanpa spasi
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Pengirim dan penerima
            $mail->setFrom('leyezziesa@gmail.com', 'BettyCare');
            $mail->addAddress($email);

            // Konten email
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            echo "<script>alert('Password baru sudah dikirim ke email Anda!'); window.location='login.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Gagal mengirim email: {$mail->ErrorInfo}');</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan!');</script>";
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Crisp Joy</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ACE1AF; /* hijau pastel sama seperti login.php */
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
            color: #fff;
            text-align: left;
            width: 50%;
            margin-right: 20px;
        }
        .login-box {
            width: 50%;
            background-color: #355E3B; /* hijau pastel */
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin: 155px;
        }
        .login-box h2 {
            color: #fff;
            margin-bottom: 20px;
        }
        .login-box label {
            display: block;
            text-align: left;
            background-color: transparent;
            font-weight: bold;
            margin-top: 10px;
            color: #2f3e24;
        }
        .login-box input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: none;
            border-radius: 8px;
            background-color: #eef3e3;
        }
        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        button {
            width: 45%;
            padding: 10px;
            background-color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            color: #2f3e24;
            transition: background 0.2s;
        }
        button:hover {
            background-color: #dce3d1;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>FORGOT PASSWORD?</h2>
            <form method="POST">
                <label>Your Email</label>
                <input type="email" name="email" required>
                <div class="button-container">
                    <button type="button" onclick="window.location.href='login.php';">Back</button>
                    <button type="submit" name="reset">Send Reset Link</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
