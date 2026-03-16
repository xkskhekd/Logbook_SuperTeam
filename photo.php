<?php
session_start();
include 'config/koneksi.php'; // Sesuaikan dengan file koneksi database

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["photo"])) {
    $username = $_POST['username'];
    $target_dir = "Uphoto/";
    
    // Buat folder jika belum ada
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = basename($_FILES["photo"]["name"]);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $new_file_name = "profile_" . $username . "." . $file_ext;
    $target_file = $target_dir . $new_file_name;

    // Cek apakah file adalah gambar
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if ($check === false) {
        echo "File bukan gambar.";
        exit;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($_FILES["photo"]["size"] > 2000000) {
        echo "Ukuran file terlalu besar.";
        exit;
    }

    // Izinkan hanya format tertentu
    $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($file_ext, $allowed_extensions)) {
        echo "Hanya format JPG, JPEG, PNG, & GIF yang diperbolehkan.";
        exit;
    }

    // Simpan file ke server
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        // Simpan ke database
        $query = "UPDATE tb_users SET PictureUsers = ? WHERE UsernameUsers = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $new_file_name, $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: content/user/userpage.php?page=ProfileU"); // Refresh halaman
    } else {
        echo "Gagal mengunggah file.";
    }
} else {
    echo "Akses tidak valid.";
}
?>
