<?php
session_start();
include 'config/koneksi.php'; // pastikan koneksi sudah di-include

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data
    $weekNumber = $_POST['week'];
    $id_user = $_POST['id_user'];

    // Validasi apakah ada data logbook untuk minggu ini
    if (!isset($_SESSION['logbook'][$weekNumber])) {
        echo "⚠️ Tidak ada data logbook untuk Minggu ke-$weekNumber.";
        exit;
    }

    $logbookMinggu = $_SESSION['logbook'][$weekNumber];
    $periode = "Minggu ke-$weekNumber";

    // Ambil 3 angka pertama dari ID user
    $prefix_user = substr($id_user, 0, 3);

    // Urutan logbook (1 - 5)
    $counter = 1;

    foreach ($logbookMinggu as $day => $data) {
        $tanggal = date("Y-m-d", strtotime($data['tanggal']));
        $jam = $data['jam'];
        $aktivitas = $data['aktivitas'];
        $hasil = $data['hasil'];
        $kendala = $data['kendala'];
        $solusi = $data['solusi'];

        // Format IDLogbook: LOG[3digitID][yyyymmdd]-[urutan]
        $formatted_date = date("Ymd", strtotime($tanggal));
        $formatted_counter = str_pad($counter, 3, "0", STR_PAD_LEFT); // ex: 001
        $id_logbook = "LOG{$prefix_user}{$formatted_date}-{$formatted_counter}";

        // Query insert
        $sql = "INSERT INTO tb_logbook 
            (IdLogbook, IdUsers, PeriodeLog, TanggalLog, JamLog, AktivLog, HasilLog, KendalaLog, SolusiLog, ParafLog, LastEdited)
            VALUES 
            ('$id_logbook', '$id_user', '$periode', '$tanggal', '$jam', '$aktivitas', '$hasil', '$kendala', '$solusi', '', NOW())";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            
            echo "❌ Gagal upload logbook untuk $day: " . mysqli_error($conn);
            exit;
        }

        $counter++; // Naikkan urutan logbook
    }

    // Kosongkan data minggu itu dari session (opsional)
    unset($_SESSION['logbook'][$weekNumber]);

    echo "<script>alert('✅ Logbook Minggu ke-$weekNumber berhasil diupload!'); window.location.href='content/user/userpage.php?page=LogbookD&week=$weekNumber';</script>";
}

?>
