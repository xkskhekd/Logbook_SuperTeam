<?php
require_once '../../config/auth.php';

// Cek login untuk role "user"
$user = checkLogin('guest');

// Sekarang kamu bisa akses ID user pakai:
$idUser = $user['IdUsers'];

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../../aset/css/userp.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #f8b16a, #fff4e8);
      font-family: 'Inter', sans-serif;
      margin: 0;
    }

    .sidebar {
      background: #fff4e8;
      min-height: 100vh;
      padding: 2rem 1rem;
      border-right: 2px solid #f8b16a;
    }

    .sidebar .nav-link {
      color: #333;
      font-weight: 500;
      border-radius: 0.5rem;
      margin-bottom: 10px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: #f8b16a;
      color: #fff;
    }

    .sidebar .profile-icon {
      width: 60px;
      height: 60px;
      background: #f28c28;
      color: #fff;
      font-weight: bold;
      font-size: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
    }

    .content {
      padding: 2rem;
    }

    .card-soft {
      background-color: #ffffff;
      border: none;
      border-radius: 1rem;
      padding: 1.5rem;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    h4 {
      font-weight: 700;
    }

    .text-muted {
      color: #6c757d !important;
    }

  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2 sidebar d-flex flex-column align-items-start">
        <div class="profile-icon mb-3">RP</div>
        <nav class="nav flex-column w-100">
          <a class="nav-link active" href="#">🏠 Dashboard</a>
          <a class="nav-link" href="#">📅 Logbook Mingguan</a>
          <a class="nav-link" href="#">📋 List Akun User dan Admin</a>
        </nav>
      </div>

      <!-- Content -->
      <div class="col-md-9 col-lg-10 content">
        <h4 class="mb-4">Ringkasan Hari Ini</h4>

        <div class="row g-3">
          <div class="col-md-4">
            <div class="card-soft">
              <div class="text-muted">Total Logbook Minggu Ini</div>
              <h3>15</h3>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-soft">
              <div class="text-muted">Jumlah Akun Terdaftar</div>
              <h3>28</h3>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-soft">
              <div class="text-muted">Aktivitas Terbaru</div>
              <p class="mb-0">User A mengisi logbook</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <button class="dashboard-btn"><a class="text-decoration-none" href="../../logout.php">Logout</a></button>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>

</html>
