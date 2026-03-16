<?php

// Ambil data user dari session atau database
$username = $_SESSION['username'];
$query = "SELECT * FROM tb_users WHERE UsernameUsers = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Ambil minggu dan hari dari URL
$weekNumber = isset($_GET['week']) ? (int)$_GET['week'] : 0;
$selectedDay = isset($_GET['day']) ? $_GET['day'] : 'Senin';

// Validasi minggu
if ($weekNumber < 1 || $weekNumber > 18) {
    echo "<div class='container-custom text-center'><h3 class='fw-bold'>Minggu Tidak Valid</h3><p>Silahkan kembali dan pilih minggu yang sesuai.</p></div>";
    exit;
}

// Daftar hari dalam seminggu
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

// Tanggal mulai dari minggu pertama (17 Februari 2025)
$startDate = strtotime("2025-02-17");
$weekStartDate = strtotime("+" . ($weekNumber - 1) . " weeks", $startDate);

// Ambil tanggal sesuai hari yang dipilih
$dayIndex = array_search($selectedDay, $days);
$selectedDate = strtotime("+" . $dayIndex . " days", $weekStartDate);
$formattedDate = strftime("%A, %d %B %Y", $selectedDate);

// Ambil data logbook dari session berdasarkan minggu dan hari yang dipilih
$logbookData = isset($_SESSION['logbook'][$weekNumber][$selectedDay]) ? $_SESSION['logbook'][$weekNumber][$selectedDay] : [
    'tanggal' => $formattedDate,
    'jam' => '09:00 - 16:00', // Default value
    'aktivitas' => '',
    'hasil' => '',
    'kendala' => '',
    'solusi' => ''
];
?>

<link href="../../aset/css/logbookF.css" rel="stylesheet">

<div class="logbook-container">
    <h4 class="section-title">LOGBOOK MINGGUAN</h4>
    
    <div class="mb-3">
        <div class="info-item"><strong>Nama</strong> <span>: <?php echo $user['NameUsers']; ?></span></div>
        <div class="info-item"><strong>NIM</strong> <span>: <?php echo $user['NIMUsers']; ?></span></div>
        <div class="info-item"><strong>Program Studi</strong> <span>: <?php echo $user['ProStuUsers']; ?></span></div>
        <div class="info-item"><strong>Divisi</strong> <span>: <?php echo $user['DivUsers']; ?></span></div>
    </div>

    <form action="../../save.php" method="POST">
        <!-- Mengirimkan minggu dan hari yang dipilih untuk menyimpan data -->
        <input type="hidden" name="week" value="<?php echo $weekNumber; ?>">
        <input type="hidden" name="day" value="<?php echo $selectedDay; ?>">

        <div class="mb-3">
            <label for="tanggal" class="form-label fw-bold">Hari/Tanggal</label>
            <input type="text" class="form-control" id="tanggal" name="tanggal" value="<?php echo $logbookData['tanggal']; ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Jam</label>
            <div class="radio-group">
                <input type="radio" id="jam1" name="jam" value="09:00 - 16:00" <?php echo ($logbookData['jam'] == '09:00 - 16:00') ? 'checked' : ''; ?>>
                <label for="jam1">09:00 - 16:00</label>

                <input type="radio" id="jam2" name="jam" value="09:00 - 12:00" <?php echo ($logbookData['jam'] == '09:00 - 12:00') ? 'checked' : ''; ?>>
                <label for="jam2">09:00 - 12:00</label>

                <input type="radio" id="jam3" name="jam" value="14:00 - 16:00" <?php echo ($logbookData['jam'] == '14:00 - 16:00') ? 'checked' : ''; ?>>
                <label for="jam3">14:00 - 16:00</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="aktivitas" class="form-label fw-bold">Aktivitas</label>
            <textarea type="text" class="form-control" id="aktivitas" name="aktivitas" value="<?php echo $logbookData['aktivitas']; ?>">
        </div>

        <div class="mb-3">
            <label for="hasil" class="form-label fw-bold">Hasil</label>
            <textarea type="text" class="form-control" id="hasil" name="hasil" value="<?php echo $logbookData['hasil']; ?>">
        </div>

        <div class="mb-3">
            <label for="kendala" class="form-label fw-bold">Kendala</label>
            <textarea type="text" class="form-control" id="kendala" name="kendala" value="<?php echo $logbookData['kendala']; ?>">
        </div>

        <div class="mb-4">
            <label for="solusi" class="form-label fw-bold">Solusi</label>
            <textarea type="text" class="form-control" id="solusi" name="solusi" value="<?php echo $logbookData['solusi']; ?>">
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-save">Save Changes</button>
        </div>
    </form>
</div>

<script src="../../aset/js/logbookF.js"></script>