<?php
require_once '../../config/auth.php';

// Cek login untuk role "user"
$user = checkLogin('user');

// Sekarang kamu bisa akses ID user pakai:
$idUser = $user['IdUsers'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Superteam Logbook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../../aset/css/userp.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
  <nav id="navbar" class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="../../aset/img/logo.png" id="logo" alt="Superteam Logo">
      </a>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" id="content" href="userpage.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="content" href="?page=LogbookC">Logbook</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="content" href="?page=ProfileU">Profile</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <?php
    include "../../config/koneksi.php";
    include "contentuser.php";
  ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>     