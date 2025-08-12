<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Confirmation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
/* Mengatur tampilan dasar halaman */
body {
    font-family: Arial, sans-serif;
    background-color: #ACE1AF;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* Container utama */
.container {
    text-align: center;
}

/* Kotak konfirmasi logout */
.logout-box {
    background-color: #355E3B;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
}

/* Teks judul */
h1 {
    font-size: 24px;
    font-weight: bold;
    color: #ffffff;
    text-transform: capitalize;
}

/* Tombol */
.buttons {
    margin-top: 20px;
    
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    margin: 10px;
    text-transform: capitalize;
}

/* Tombol batal */
.cancel {
    background-color: #dce3d1;
    color: #2c3e50;
}

/* Tombol konfirmasi */
.confirm {
    background-color: #dce3d1;
    color: #2c3e50;
}
</style>
<body>
    <div class="container">
        <div class="logout-box">
            <h1>Are you sure wanna logout? :(</h1>
            <div class="buttons">
                <!-- Tombol batal -->
                <button class="btn cancel" onclick="window.location.href='dashboard_superadmin.php';">No, let me back</button>
                <!-- Tombol konfirmasi logout -->
                <button class="btn confirm" onclick="window.location.href='landing_page.php';">Yes, Thank you Betty !</button>
            </div>
        </div>
    </div>
</body>
</html>
