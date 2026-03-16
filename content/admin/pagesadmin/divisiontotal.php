<style>
    body {
      background-color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
      animation: fadeIn 1s ease-in-out;
    }

    .custom-card {
      background-color: #f9d7aa;
      border-radius: 20px;
      padding: 30px;
      margin-top: 40px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      animation: fadeIn 1.5s ease-in-out;
    }

    table {
      background-color: white;
      border-radius: 10px;
      overflow: hidden;
      animation: fadeIn 2s ease-in-out;
    }

    thead {
      background-color: #ffffff;
      color: #5a3e2b;
      font-weight: bold;
      font-size: 1rem;
    }

    tbody tr {
      transition: all 0.3s ease;
    }

    tbody tr:hover {
      background-color: #ffe6c7;
      transform: scale(1.01);
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    th, td {
      text-align: center;
      vertical-align: middle;
      padding: 10px;
    }

    h2 {
      color: #5a3e2b;
      font-weight: bold;
      margin-bottom: 20px;
      text-shadow: 1px 1px #fff;
    }

    @media (max-width: 768px) {
      .custom-card {
        padding: 20px;
      }

      table {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="custom-card">
    <h2 class="text-center">JUMLAH DIVISI</h2>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>NO.</th>
            <th>Nama Divisi</th>
            <th>Jumlah Anggota</th>
          </tr>
        </thead>
        <tbody id="table-body">
          <!-- Data akan dimasukkan dari JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Bootstrap 5.3 JS & Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

<script>
  const divisions = [
    { name: "Divisi Bendahara", members: 2 },
    { name: "Divisi Branding", members: 3 },
    { name: "Divisi Event Organizer", members: 12 },
    { name: "Divisi Kearsipan", members: 2 },
    { name: "Divisi Marketing", members: 6 },
    { name: "Divisi Programmer", members: 4 },
    { name: "Divisi Sekretaris", members: 3 },
    { name: "Divisi Social Media Officer", members: 8 },
    { name: "Divisi Tracer Study", members: 3 }
  ];

  const tableBody = document.getElementById('table-body');

  divisions.forEach((division, index) => {
    const row = `
      <tr>
        <td>${index + 1}</td>
        <td>${division.name}</td>
        <td>${division.members}</td>
      </tr>
    `;
    tableBody.innerHTML += row;
  });
</script>

</body>