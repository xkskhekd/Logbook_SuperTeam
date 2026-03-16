<?php

// Jumlah user (role = user)
$queryUser = "SELECT COUNT(*) as total_user FROM tb_users WHERE RoleUsers = 'user'";
$resultUser = $conn->query($queryUser);
$dataUser = $resultUser->fetch_assoc();
$totalUser = $dataUser['total_user'];

// Jumlah logbook
$queryLogbook = "SELECT COUNT(*) as total_logbook FROM tb_logbook";
$resultLogbook = $conn->query($queryLogbook);
$dataLogbook = $resultLogbook->fetch_assoc();
$totalLogbook = $dataLogbook['total_logbook'];


switch ($_GET['page']?? 'adminpage.php') {
    case 'DivisionT':
        include 'pagesadmin/divisiontotal.php';
        break;

    case 'LogbookT':
        include 'pagesadmin/logbooktotal.php';
        break;

        case 'UserT':
            include 'pagesadmin/usertotal.php';
            break;

            case 'AccountA':
                include 'pagesadmin/addaccount.php';
                break;
                case 'DownloadL':
                    include 'pagesadmin/downloadlogbook.php';
                    break;

    default:
        ?>
        
      <h5 class="text-dark mb-4">Dashboard Admin</h5>
      
      <div class="container my-4">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
            <a href="?page=LogbookT" class="text-decoration-none">
                <div class="card-custom text-center p-4">
                    <div class="icon">🗂️</div>
                    <h2><?= $totalLogbook ?></h2>
                    <p>Jumlah logbook dikumpulkan</p>
                </div>
            </a>
            </div>

            <div class="col-md-3 col-sm-6">
            <a href="?page=AccountA" class="text-decoration-none">
                <div class="card-custom text-center p-4">
                    <div class="icon">➕</div>
                    <h2>Tambahkan</h2>
                    <p>Akun</p>
                </div>
            </a>
            </div>

            <div class="col-md-3 col-sm-6">
            <a href="?page=DivisionT" class="text-decoration-none">
                <div class="card-custom text-center p-4">
                    <div class="icon">📋</div>
                    <h2>9</h2>
                    <p>Jumlah divisi</p>
                </div>
            </a>
            </div>

            <div class="col-md-3 col-sm-6">
            <a href="?page=UserT" class="text-decoration-none">
                <div class="card-custom text-center p-4">
                    <div class="icon">👥</div>
                    <h2><?= $totalUser ?></h2>
                    <p>Jumlah user</p>
                </div>
            </a>
            </div>
        </div>
    
        <?php
        break;
}
?>