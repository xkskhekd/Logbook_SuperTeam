document.querySelectorAll('.bullet-textarea').forEach(function (textarea) {
  textarea.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault(); // Cegah enter default

      const cursorPos = this.selectionStart;
      const value = this.value;
      const before = value.substring(0, cursorPos);
      const after = value.substring(cursorPos);

      // Tambah bullet point baru
      const newValue = before + '\n• ' + after;
      this.value = newValue;

      // Pindahkan kursor setelah bullet
      this.selectionStart = this.selectionEnd = cursorPos + 3;
    }
  });

  // Tambah bullet saat pertama kali di klik jika kosong
  textarea.addEventListener('focus', function () {
    if (this.value.trim() === '') {
      this.value = '• ';
    }
  });
});
