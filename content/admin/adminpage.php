<?php
require_once '../../config/auth.php';

// Cek login untuk role "user"
$user = checkLogin('admin');

// Sekarang kamu bisa akses ID user pakai:
$idUser = $user['IdUsers'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../../aset/css/adminp.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    
    
    <!-- Sidebar -->
    <div class="col-md-2 sidebar d-flex flex-column align-items-center">
      <div class="logo">
        <img src="../../aset/img/logo.png" class="img-fluid rounded-circle mb-2" alt="Logo">
        <div>Superteam Academy</div>
      </div>
      <button class="dashboard-btn"><a class="text-decoration-none" href="adminpage.php">Dashboard</a></button>
      <button class="dashboard-btn"><a class="text-decoration-none" href="../../logout.php">Logout</a></button>
      <button class="dashboard-btn"><a class="text-decoration-none" href="?page=DownloadL">Download</a></button>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 content">
    <section>
        <?php
            include "../../config/koneksi.php";
            include "contentadmin.php";
        ?>
    </section>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>

</body>
</html>