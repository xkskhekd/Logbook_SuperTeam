let selectedDay = '';

function selectDay(button, day) {
  document.querySelectorAll('.btn-day').forEach((btn) => btn.classList.remove('active'));
  button.classList.add('active');
  selectedDay = day;
}

function previewLogbook(week) {
  if (!selectedDay) {
    alert('Silakan pilih hari terlebih dahulu.');
    return;
  }
  window.location.href = `?page=LogbookF&week=${week}&day=${selectedDay}`;
}
