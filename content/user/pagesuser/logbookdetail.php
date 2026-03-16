<?php

// Cek login dan ambil ID user
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Anda belum login!'); window.location='../../login.php';</script>";
    exit;
}

// Ambil ID user dari session dan buat array user
$user = [
    'IdUsers' => $_SESSION['id_user']
];

// Ambil week dari URL
$weekNumber = isset($_GET['week']) ? (int)$_GET['week'] : 0;
if ($weekNumber < 1 || $weekNumber > 18) {
    echo "<div class='container-custom text-center'><h3 class='fw-bold'>Minggu Tidak Valid</h3><p>Silahkan kembali dan pilih minggu yang sesuai.</p></div>";
    exit;
}
?>

<link href="../../aset/css/logbookD.css" rel="stylesheet">

    <div class="container-custom">
        <div class="text-center mt-4">
            <h3 class="fw-bold">Minggu ke-<?php echo $weekNumber; ?></h3>
            <p>Silahkan pilih hari yang ingin anda isi</p>
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-3 my-3">
            <button class="btn btn-day" onclick="selectDay(this, 'Senin')">SENIN</button>
            <button class="btn btn-day" onclick="selectDay(this, 'Selasa')">SELASA</button>
            <button class="btn btn-day" onclick="selectDay(this, 'Rabu')">RABU</button>
            <button class="btn btn-day" onclick="selectDay(this, 'Kamis')">KAMIS</button>
            <button class="btn btn-day" onclick="selectDay(this, 'Jumat')">JUMAT</button>
        </div>

        <div class="d-flex justify-content-center gap-2 mt-4">
            <!-- Upload button -->
            <form action="../../upload.php" method="post">
                <input type="hidden" name="week" value="<?php echo $weekNumber; ?>">
                <input type="hidden" name="id_user" value="<?php echo $user['IdUsers']; ?>">
                <button type="submit" name="upload" class="btn btn-upload px-4 py-2">Upload</button>
            </form>

            <!-- Preview button -->
            <form onsubmit="event.preventDefault(); previewLogbook(weekNumber);">
    <button type="submit" class="btn btn-preview px-4 py-2">Preview</button>
</form>
        </div>
    </div>

    <script>
    const weekNumber = <?= $weekNumber ?>;
    </script>
<script src="../../aset/js/logbookD.js"></script>


