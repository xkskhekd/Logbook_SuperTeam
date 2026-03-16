<?php
include '../../config/koneksi.php';

// Ambil divisi unik
$divisiQuery = mysqli_query($conn, "SELECT DISTINCT DivUsers FROM tb_users ORDER BY DivUsers");
$divisiList = mysqli_fetch_all($divisiQuery, MYSQLI_ASSOC);

// Ambil input filter
$selectedDivisi = $_GET['divisi'] ?? '';
$selectedPeriode = $_GET['periode'] ?? '';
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
    vertical-align: top;
    text-align: left;
  }
  .container {
    max-width: 1000px;
    margin: 30px auto;
  }
  h5 {
    font-weight: 600;
    margin-bottom: 20px;
  }
</style>

<div class="container">
  <h5 class="text-center">Download Logbook Mingguan Per Divisi</h5>

  <form method="GET" action="">
    <div class="mb-3">
      <label>Divisi:</label>
      <select name="divisi" class="form-control" onchange="this.form.submit()">
        <option value="">-- Pilih Divisi --</option>
        <?php foreach ($divisiList as $d): ?>
          <option value="<?= $d['DivUsers'] ?>" <?= $selectedDivisi == $d['DivUsers'] ? 'selected' : '' ?>>
            <?= $d['DivUsers'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <?php if ($selectedDivisi): ?>
      <div class="mb-3">
        <label>Periode / Minggu:</label>
        <select name="periode" class="form-control" onchange="this.form.submit()">
          <option value="">-- Pilih Minggu --</option>
          <?php
          $periodeQuery = mysqli_query($conn, "
            SELECT DISTINCT PeriodeLog FROM tb_logbook l
            JOIN tb_users u ON l.IdUsers = u.IdUsers
            WHERE u.DivUsers = '$selectedDivisi'
            ORDER BY PeriodeLog DESC
          ");
          while ($p = mysqli_fetch_assoc($periodeQuery)):
          ?>
            <option value="<?= $p['PeriodeLog'] ?>" <?= $selectedPeriode == $p['PeriodeLog'] ? 'selected' : '' ?>>
              <?= $p['PeriodeLog'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
    <?php endif; ?>
  </form>

  <?php if ($selectedDivisi && $selectedPeriode): ?>
    <div class="table-responsive mt-4">
      <table class="table table-bordered custom-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Logbook Mingguan (<?= $selectedPeriode ?>)</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $usersQuery = mysqli_query($conn, "SELECT * FROM tb_users WHERE DivUsers = '$selectedDivisi'");
          $no = 1;
          while ($user = mysqli_fetch_assoc($usersQuery)):
            $id = $user['IdUsers'];
            $logQuery = mysqli_query($conn, "
              SELECT * FROM tb_logbook 
              WHERE IdUsers = '$id' AND PeriodeLog = '$selectedPeriode' 
              ORDER BY TanggalLog ASC
            ");
            $logs = mysqli_fetch_all($logQuery, MYSQLI_ASSOC);
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $user['NameUsers'] ?></td>
              <td>
                <?php if ($logs): ?>
                  <ul class="mb-0">
                    <?php foreach ($logs as $log): ?>
                      <li><strong><?= $log['TanggalLog'] ?></strong>: <?= $log['AktivLog'] ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php else: ?>
                  <em>Tidak ada logbook</em>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($logs): ?>
                  <a href="../../print.php?id_user=<?= $user['IdUsers'] ?>&periode=<?= urlencode($selectedPeriode) ?>" class="btn btn-sm btn-danger" target="_blank">
                    Download PDF
                  </a>
                <?php else: ?>
                  <span class="badge bg-secondary">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
