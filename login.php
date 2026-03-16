<?php
session_start();
include 'config/koneksi.php'; // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM tb_users WHERE UsernameUsers='$username'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query error: " . mysqli_error($conn)); // Menampilkan error query jika ada
    }

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['PassUsers'])) {
            $_SESSION['username'] = $row['UsernameUsers'];
            $_SESSION['role'] = $row['RoleUsers'];
            $_SESSION['id_user'] = $row['IdUsers'];
            
            // Redirect berdasarkan peran pengguna
            if ($row['RoleUsers'] === 'admin') {
                header("Location: content/admin/adminpage.php");
                exit();
            } elseif ($row['RoleUsers'] === 'user') {
                header("Location: content/user/userpage.php");
                exit();
            } elseif ($row['RoleUsers'] === 'guest') {
                header("Location: content/guest/guestpage.php");
                exit();
            }
        } else {
            echo "<script>alert('Password salah!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGBOOK</title>
    <link rel="stylesheet" href="aset/css/style.css">
    <link rel="stylesheet" href="aset/css/login.css">
    
</head>
<body>



    <div class="container">
        <div class="form-box login">
            <form action="" method="POST">
                <h3>Login</h3>
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required />
                    <i class="bx bxs-user"></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required />
                    <i class="bx bxs-lock-alt"></i>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>
        </div>


        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <h1>HELLO SUPERTEAM</h1>
                <h1>MY FRIEND👋🏻</h1>
                <p>Semangat untuk hari ini?</p>
            </div>
        </div>
    </div>

    <script src="aset/js/script.js"></script>
</body>
</html>