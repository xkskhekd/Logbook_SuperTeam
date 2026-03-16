function logout() {
  if (confirm('Apakah Anda yakin ingin logout?')) {
    window.location.href = '../../logout.php'; // Ganti dengan halaman logout yang sesuai
  }
}
