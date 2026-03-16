<?php
include '../../config/koneksi.php'; // Ganti dengan koneksi database kamu

// Ambil data logbook dengan join ke tabel users
$query = "
SELECT l.PeriodeLog, l.TanggalLog, l.JamLog, u.NameUsers
FROM tb_logbook l
JOIN tb_users u ON l.IdUsers = u.IdUsers
ORDER BY l.TanggalLog DESC
";
$result = mysqli_query($conn, $query);
$logbooks = mysqli_fetch_all($result, MYSQLI_ASSOC);
$totalLogbook = count($logbooks);
$perPage = 50;
$totalPages = ceil($totalLogbook / $perPage);
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$startIndex = ($page - 1) * $perPage;
$currentData = array_slice($logbooks, $startIndex, $perPage);
?>

<style>
    body {
      background-color: #fffaf5;
      font-family: 'Segoe UI', sans-serif;
    }

    .custom-table {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    th {
      background-color: #f7c38a;
      text-align: center;
    }

    td {
      vertical-align: middle;
      text-align: center;
    }

    .table-container {
      max-width: 1000px;
      margin: auto;
      margin-top: 30px;
    }

    h5 {
      font-weight: 600;
      margin-bottom: 20px;
    }

    .pagination {
      justify-content: center;
      margin-top: 20px;
    }
  </style>
</head>

<body>
  <div class="container table-container">
    <h5 class="text-center">JUMLAH LOGBOOK DIKUMPULKAN</h5>
    <div class="table-responsive">
      <table class="table table-bordered custom-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Periode Log</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Jam</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($currentData) > 0): ?>
            <?php foreach ($currentData as $index => $log): ?>
              <tr>
                <td><?= $startIndex + $index + 1 ?></td>
                <td><?= htmlspecialchars($log['PeriodeLog']) ?></td>
                <td><?= htmlspecialchars($log['NameUsers']) ?></td>
                <td><?= htmlspecialchars($log['TanggalLog']) ?></td>
                <td><?= htmlspecialchars($log['JamLog']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5">Belum ada data logbook.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav>
      <ul class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
</body>