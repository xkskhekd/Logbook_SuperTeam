<style>
    body {
      background: linear-gradient(to right, #f8b16a, #fff4e8);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      background-color: #ffffff;
      padding: 2rem;
      transition: transform 0.3s;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .btn-custom {
      background: linear-gradient(to right, #f28c28, #f8b16a);
      border: none;
      color: #fff;
    }
    .btn-custom:hover {
      background: linear-gradient(to right, #f8b16a, #f28c28);
    }
    label {
      color: #333; /* abu-abu gelap untuk label */
    }
    .form-control {
      border-radius: 10px;
      border: 1px solid #f8b16a;
    }
    .form-control:focus {
      border-color: #f28c28;
      box-shadow: 0 0 0 0.25rem rgba(242, 140, 40, 0.25);
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="card p-4 shadow" style="width: 100%; max-width: 500px; border-radius: 20px;">
    <h2 class="text-center mb-4" style="color: #f28c28;">Form Registrasi</h2>
    <form id="registrationForm" method="POST" action="../../registrasi.php">
      <!-- Form Inputs -->
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Program Studi</label>
        <input type="text" name="prodi" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label">Divisi</label>
        <select class="form-select" name="divisi">
          <option selected>Pilih Divisi</option>
          <option value="Bendahara">Bendahara</option>
          <option value="Branding">Branding</option>
          <option value="Event Organizer">Event Organizer</option>
          <option value="Kearsipan">Kearsipan</option>
          <option value="Marketing">Marketing</option>
          <option value="Programmer">Programmer</option>
          <option value="Sekretaris">Sekretaris</option>
          <option value="Social Media Officer">Social Media Officer</option>
          <option value="Tracer Study">Tracer Study</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" name="role">
          <option selected>Pilih Role</option>
          <option value="Admin">Admin</option>
          <option value="User">User</option>
          <option value="Guest">Guest</option>
        </select>
      </div>
      <button type="submit" class="btn btn-custom w-100">Register</button>
    </form>
  </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Enable all popovers
    document.addEventListener('DOMContentLoaded', function () {
      var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
      var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl, {
          trigger: 'focus',
          placement: 'top'
        })
      })
    });
  </script>

<script>
  document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const username = document.querySelector('[name="username"]').value.trim();
    const password = document.querySelector('[name="password"]').value.trim();
    const nama     = document.querySelector('[name="nama"]').value.trim();
    const nim      = document.querySelector('[name="nim"]').value.trim();
    const prodi    = document.querySelector('[name="prodi"]').value.trim();
    const divisi   = document.querySelector('[name="divisi"]').value;
    const role     = document.querySelector('[name="role"]').value;

    const hurufRegex = /^[A-Za-z\s'!]+$/;
    const angkaRegex = /^[0-9]+$/;

    // Cek field kosong
    if (!username || !password || !nama || !nim || !prodi || divisi === "Pilih Divisi" || role === "Pilih Role") {
      alert('Semua field wajib diisi!');
      e.preventDefault();
      return;
    }

    if (!hurufRegex.test(nama)) {
      alert('Nama hanya boleh huruf dan spasi!');
      e.preventDefault();
      return;
    }

    if (!hurufRegex.test(prodi)) {
      alert('Program Studi hanya boleh huruf dan spasi!');
      e.preventDefault();
      return;
    }

    if (!angkaRegex.test(nim)) {
      alert('NIM hanya boleh angka!');
      e.preventDefault();
      return;
    }
  });
</script>


</body>