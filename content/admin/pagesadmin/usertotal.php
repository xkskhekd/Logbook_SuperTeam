<?php

// Ambil data user dengan role 'user'
$query = "SELECT UsernameUsers, NameUsers, DivUsers FROM tb_users WHERE RoleUsers = 'user'";
$result = $conn->query($query);
$no = 1;
?>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<link rel="stylesheet" href="../../aset/css/userT.css" />

<body>
  <div class="container my-4">
    <h6 class="fw-bold mb-3" id="h6">DAFTAR USER</h6>

    <div class="table-container">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <?php
          $rows = [];
          while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
          }

          $chunks = array_chunk($rows, 15); // Bagi per 15 user
          $slideNo = 1;
          foreach ($chunks as $chunk) {
            echo '<div class="swiper-slide">';
            echo '<div class="table-responsive">';
            echo '<table class="table custom-table">';
            echo '<thead class="table-light">
                    <tr>
                      <th>NO.</th>
                      <th>Username</th>
                      <th>Nama Lengkap</th>
                      <th>Divisi</th>
                    </tr>
                  </thead><tbody>';
            foreach ($chunk as $index => $user) {
              echo "<tr>
                      <td>" . (($slideNo - 1) * 15 + $index + 1) . ".</td>
                      <td>" . htmlspecialchars($user['UsernameUsers']) . "</td>
                      <td>" . htmlspecialchars($user['NameUsers']) . "</td>
                      <td>" . htmlspecialchars($user['DivUsers']) . "</td>
                    </tr>";
            }
            echo '</tbody></table></div></div>';
            $slideNo++;
          }
          ?>
        </div>

        <!-- Navigasi panah -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

        <!-- Navigasi bulat (opsional) -->
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </div>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

  <!-- Inisialisasi Swiper -->
  <script src="../../aset/js/userT.js"></script>
</body>
