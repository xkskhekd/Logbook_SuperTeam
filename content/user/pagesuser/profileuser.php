<?php
// Ambil data user dari database
$username = $_SESSION['username'];
$query = "SELECT * FROM tb_users WHERE UsernameUsers = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>


<link href="../../aset/css/profileU.css" rel="stylesheet">

<div class="container mt-4">
    <div class="card profile-card text-center shadow-sm">
        <div class="card-body">
            <div class="profile-img-container">
            <img src="<?php echo !empty($user['PictureUsers']) ? '../../Uphoto/' . $user['PictureUsers'] : '../../aset/img/default.png'; ?>" 
     alt="Profile Picture" class="rounded-circle img-thumbnail profile-img">

                <form action="../../photo.php" method="POST" enctype="multipart/form-data">
                    <input type="file" id="photo" name="photo" accept="image/*" onchange="this.form.submit()" hidden>
                    <input type="hidden" name="username" value="<?php echo $user['UsernameUsers']; ?>">
                    <label for="photo" id="upload_font" class="btn btn-outline-primary btn-sm mt-2">Upload Foto</label>
                </form>
            </div>
            <h5 id="profile_font" class="mt-3 fw-bold"><?php echo $user['UsernameUsers']; ?></h5>
            <p id="profile_font" class="text-muted"><?php echo $user['NIMUsers']; ?></p>
            <button id="logout_btn" class="btn btn-sm" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i>Logout
            </button>
        </div>
    </div>
</div>



    <div class="data-card">
        <h5>DATA DIRI</h5>
        <p><strong>Nama</strong> : <?php echo $user['NameUsers']; ?></p>
        <p><strong>NIM</strong> : <?php echo $user['NIMUsers']; ?></p>
        <p><strong>Jurusan</strong> : <?php echo $user['ProStuUsers']; ?></p>
        <p><strong>Divisi</strong> : <?php echo $user['DivUsers']; ?></p>
        <p><strong>Periode</strong> : 2025</p>
    </div>

    <script src="../../aset/js/logout.js"></script>

    