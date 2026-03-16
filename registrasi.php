<?php
include 'config/koneksi.php'; // Sesuaikan dengan file koneksi database
// Ambil data dari form
$username   = $_POST['username'];
$password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
$nama       = $_POST['nama'];
$nim        = $_POST['nim'];
$prodi      = $_POST['prodi'];
$divisi     = $_POST['divisi'];
$role       = $_POST['role'];

// Buat 4 angka terakhir dari NIM
$last4NIM = substr($nim, -3);

// Ambil huruf pertama nama dan ubah ke urutan alfabet
$firstChar = strtoupper($nama[0]);
$alphaOrder = ord($firstChar) - ord('A') + 1;
$alphaOrder = str_pad($alphaOrder, 2, '0', STR_PAD_LEFT); // Tambah 0 di depan kalau < 10


// Mapping divisi ke kode
$divisiMap = [
  "Bendahara" => "01",
  "Branding" => "02",
  "Event Organizer" => "03",
  "Kearsipan" => "04",
  "Marketing" => "05",
  "Programmer" => "06",
  "Sekretaris" => "07",
  "Social Media Officer" => "08",
  "Tracer Study" => "09"
];

$kodeDivisi = isset($divisiMap[$divisi]) ? $divisiMap[$divisi] : "00"; // default jika tidak ditemukan

// Ambil jumlah user untuk menentukan nomor urut ID
$result = $conn->query("SELECT COUNT(*) as total FROM tb_users");
$data = $result->fetch_assoc();
$nomorUrut = str_pad($data['total'] + 1, 2, '0', STR_PAD_LEFT); // contoh: 05

// Generate ID sesuai format
$customId = "$nomorUrut$kodeDivisi$last4NIM$alphaOrder";

// Simpan ke database
$sql = "INSERT INTO tb_users (IdUsers, UsernameUsers, PassUsers, NameUsers, NIMUsers, ProStuUsers, DivUsers, RoleUsers)
        VALUES ('$customId', '$username', '$password', '$nama', '$nim', '$prodi', '$divisi', '$role')";

$check = $conn->query("SELECT * FROM tb_users WHERE IdUsers = '$customId'");
if ($check->num_rows > 0) {
  echo "<script>alert('ID sudah digunakan, coba lagi.'); window.history.back();</script>";
  exit;
}

if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Registrasi berhasil!'); window.location.href='content/admin/adminpage.php?page=AccountA';</script>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>

