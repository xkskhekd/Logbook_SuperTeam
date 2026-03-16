<?php
session_start();

// Pastikan data yang diterima valid
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $weekNumber = $_POST['week']; // Ambil minggu yang dipilih
    $selectedDay = $_POST['day']; // Ambil hari yang dipilih

    // Simpan data logbook berdasarkan minggu dan hari
    $_SESSION['logbook'][$weekNumber][$selectedDay] = [
        'tanggal' => $_POST['tanggal'],
        'jam' => $_POST['jam'],
        'aktivitas' => $_POST['aktivitas'],
        'hasil' => $_POST['hasil'],
        'kendala' => $_POST['kendala'],
        'solusi' => $_POST['solusi']
    ];

    // Redirect kembali ke halaman yang sama
    header("Location: {$_SERVER['HTTP_REFERER']}");
    exit();
}
?>
