document.addEventListener('DOMContentLoaded', function () {
  const logbookList = document.getElementById('logbookList');
  const weeks = [
    '17 - 21 Februari',
    '24 - 28 Februari',
    '3 - 7 Maret',
    '10 - 14 Maret',
    '17 - 21 Maret',
    '24 - 28 Maret',
    '31 Maret - 4 April',
    '7 - 11 April',
    '14 - 18 April',
    '21 - 25 April',
    '28 April - 2 Mei',
    '5 - 9 Mei',
    '12 - 16 Mei',
    '19 - 23 Mei',
    '26 - 30 Mei',
    '2 - 6 Juni',
    '9 - 13 Juni',
    '16 - 20 Juni',
  ];

  // Ambil tanggal yang diperbolehkan dari PHP ke JS
  const allowedDates = window.allowedDates;
  const currentDate = new Date();
  currentDate.setHours(0, 0, 0, 0); // Pastikan waktu adalah tengah malam

  weeks.forEach((week, index) => {
    const weekNumber = index + 1;

    // Cek apakah tanggal minggu ini ada di allowedDates
    if (allowedDates[weekNumber]) {
      const startDate = new Date(allowedDates[weekNumber][0]); // Senin
      const endDate = new Date(allowedDates[weekNumber][4]); // Jumat

      startDate.setHours(0, 0, 0, 0); // Set waktu ke awal hari
      endDate.setHours(23, 59, 59, 999); // Set waktu ke akhir hari

      let statusClass = '';
      let icon = 'fas fa-lock text-secondary'; // Default: Dikunci
      let isClickable = false;
      let imageSrc = 'locked.png'; // Default image for locked

      // Cek apakah hari ini berada dalam rentang tanggal yang diperbolehkan
      if (currentDate >= startDate && currentDate <= endDate) {
        imageSrc = 'edit.png'; // Week can be accessed
        isClickable = true;
        statusClass = 'clickable-logbook';
      } else if (currentDate < startDate) {
        statusClass = 'upcoming-logbook'; // Minggu mendatang
      } else {
        imageSrc = 'done.png'; // Week is done
        statusClass = 'past-logbook'; // Minggu sudah lewat
      }

      const logbookItem = document.createElement('div');
      logbookItem.className = `col-12 ${statusClass}`;
      logbookItem.innerHTML = `<div class="logbook-card p-3 d-flex flex-row justify-content-between align-items-center" data-week="${weekNumber}">
                    <div>
                        <h5 class="fw-bold">Minggu ke-${weekNumber}</h5>
                        <p class="mb-0">${week}</p>
                    </div>
                    <img src="../../aset/img/${imageSrc}" alt="Status Icon" class="fa-2x" />
                </div>`;

      // Menambahkan interaksi klik jika minggu tersebut dapat diklik
      if (isClickable) {
        logbookItem.style.cursor = 'pointer'; // Menunjukkan bahwa bisa diklik
        logbookItem.addEventListener('click', function () {
          window.location.href = '?page=LogbookD&week=' + weekNumber;
        });
      }

      logbookList.appendChild(logbookItem);
    }
  });
});
