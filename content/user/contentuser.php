<?php
switch ($_GET['page']?? 'userpage.php') {
    case 'LogbookC':
        include 'pagesuser/logbookcreate.php';
        break;

    case 'ProfileU':
        include 'pagesuser/profileuser.php';
        break;

        case 'LogbookD':
            include 'pagesuser/logbookdetail.php';
            break;

            case 'LogbookF':
                include 'pagesuser/logbookform.php';
                break;

    default:
        ?>
        <!-- Hero Section -->
  <div class="jumbotron py-5">
    <div class="container">
      <div class="row align-items-center">
        <!-- Left Text -->
        <div class="col-md-6 ps-5">
          <h1 style="color: #f28c28;">SUPERTEAM!</h1>
          <h2 style="color: #5a2e1c;">LOGBOOK DIGITAL</h2>
          <p style="font-size: 18px;">Dokumentasikan aktivitas, hasil, kendala, solusi dan progresmu cukup<br>dengan satu platform</p>
        </div>
        <!-- Right Image -->
        <div class="col-md-6 text-center">
          <img src="../../aset/img/jumbotron.png" id="img_jumbo" class="img-fluid" alt="Superteam Illustration">
        </div>
      </div>
    </div>
  </div>
  
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#F4C17E " fill-opacity="1" d="M0,256L24,229.3C48,203,96,149,144,133.3C192,117,240,139,288,149.3C336,160,384,160,432,170.7C480,181,528,203,576,186.7C624,171,672,117,720,101.3C768,85,816,107,864,122.7C912,139,960,149,1008,138.7C1056,128,1104,96,1152,117.3C1200,139,1248,213,1296,202.7C1344,192,1392,96,1416,48L1440,0L1440,320L1416,320C1392,320,1344,320,1296,320C1248,320,1200,320,1152,320C1104,320,1056,320,1008,320C960,320,912,320,864,320C816,320,768,320,720,320C672,320,624,320,576,320C528,320,480,320,432,320C384,320,336,320,288,320C240,320,192,320,144,320C96,320,48,320,24,320L0,320Z"></path></svg>

        <?php
        break;
}
?>