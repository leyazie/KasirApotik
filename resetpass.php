

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset</title>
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
        background-color:#9aa78d;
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
        <h2 class="welcome-text">wELcOme to alMee</h2>
        <div class="login-box">
            <h2>FORGOT PASSWORD?</h2>   
            <form method="POST">
                <label>New password</label>
                <input type="password" name="password" placeholder="Password" required>
                <div class="button-container">
                    <button type="submit" onclick="window.location.href='login.php';">Back</button>
                    <button type="submit" name="reset">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>