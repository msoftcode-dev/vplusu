<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title><?php if(isset($heading)){ echo $heading;}else{ echo  $settings->main_title." | ".$settings->main_sub_title."ERP System";}; ?></title>
    <base href="<?=base_url();?>">
    <link rel="touch-icon" sizes="128x100" href="img/ico.png">
	<link rel="icon" type="image/png" sizes="128x100" href="img/ico.png">
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
    <meta name="viewport" content="width=device-width" />
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="assets/css/sb-admin-2.css" rel="stylesheet">
    <!-- Bootstrap core CSS     -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/chosen.min.css" rel="stylesheet" />
    <link href="assets/css/animate.min.css" rel="stylesheet"/>
    <link href="assets/css/jquery-ui.min.css" rel="stylesheet"/>
    <link href="assets/css/buttons.dataTables.min.css" rel="stylesheet"/>
     <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
     <script src="assets/vendor/jquery/jquery.min.js"></script>
       <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
     <script src="assets/js/jquery-ui.min.js"></script>
<style>
body,html{
    font-family: '<?=str_replace("-"," ",$settings->font_full);?>' !important;
}
</style>
</head>
<?php if($settings->context_menu==1){ 
  $contextmenu = 'oncontextmenu="return false;"';
  ?> 
  <script type="text/javascript">
        $(document).keydown(function (event) {
            if (event.keyCode == 123) {
                return false;
            }
            else if ((event.ctrlKey && event.shiftKey && event.keyCode == 73) || (event.ctrlKey && event.shiftKey && event.keyCode == 74)) {
                return false;
            }
        });
    </script>
  <?php } else {  $contextmenu =  ""; ?> 
    
  <?php } ?>
<body id="page-top" class="sidebar-toggled" <?=$contextmenu;?>>
  <div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav <?=$settings->side_nav_bg;?> sidebar sidebar-dark accordion toggled act-nav" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="erp">
        <div class="sidebar-brand-icon rotate-n-15">
<!--          <i class="fas fa-laugh-wink"></i>-->
      <?php if($settings->main_logo != ""){
            $img = "images/".$settings->main_logo;
        }else{
            $img = "img/logo.png";
        } ?>
       <img src="<?=$img;?>" alt="" style="width:45px">
        </div>
        <div class="sidebar-brand-text mx-3 <?=$settings->side_nav_color;?>">ERP <sup>3.01</sup></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item">
        <a class="nav-link <?=$settings->side_nav_color;?>" href="erp">
          <i class="fas fa-fw fa-chart-line <?=$settings->side_nav_color;?>"></i>
          <span>Dashboard</span></a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">
      <!-- Heading -->
      <!-- Nav Item - Pages Collapse Menu -->
      <?php if($user_permission): ?>
         <?php if(in_array('academic', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseEducational" aria-expanded="true" aria-controls="collapseEducational">
          <i class="fas fa-graduation-cap <?=$settings->side_nav_color;?>"></i>
          <span>Academic</span>
        </a>
        <div id="collapseEducational" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="batch/manage"><i class="fas fa-list"></i> Batch/Program</a>
            <a class="collapse-item" href="batch/create"><i class="fas fa-plus"></i>  New Batch/Program</a>
            <a class="collapse-item" href="classname/manage"><i class="fab fa-odnoklassniki-square"></i>  Classes</a>
            <a class="collapse-item" href="classname/create"><i class="fas fa-plus"></i>  New Class</a>
            <a class="collapse-item" href="sessions/manage"><i class="far fa-calendar-alt"></i>   Session Years</a>
            <a class="collapse-item" href="sessions/create"><i class="fas fa-plus"></i>  New Session</a>
            <a class="collapse-item" href="subjects/manage"><i class="fas fa-book"></i>  Subjects</a>
            <a class="collapse-item" href="subjects/create"><i class="fas fa-plus"></i>  New Subject</a>
            <a class="collapse-item" href="courses/manage"><i class="fas fa-book-open"></i>  Courses</a>
            <a class="collapse-item" href="courses/create"><i class="fas fa-plus"></i>  New Course</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      admission module navbar view-->
 <?php if(in_array('admission', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseAdmit" aria-expanded="true" aria-controls="collapseAdmit">
          <i class="fas fa-fw fa-user-graduate <?=$settings->side_nav_color;?>"></i>
          <span>Admissions</span>
        </a>
        <div id="collapseAdmit" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="student/manage"><i class="fas fa-users"></i>  Students</a>
            <a class="collapse-item" href="student/create"><i class="fas fa-plus"></i>  New Student</a>
            <a class="collapse-item" href="student/geRecordWindow"><i class="fas fa-file-powerpoint"></i>  Student Record</a>
            <a class="collapse-item" href="student/exportStudentData"><i class="fas fa-fw fa-download"></i>  Export Student's Data</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      admission module navbar view-->
<!--      admission module navbar view-->
 <?php if(in_array('teacher', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseTeacher" aria-expanded="true" aria-controls="collapseTeacher">
          <i class="fas fa-user-tie <?=$settings->side_nav_color;?>"></i>
          <span>Teachers</span>
        </a>
        <div id="collapseTeacher" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="staff/manage"><i class="fas fa-male"></i>  Teacher List</a>
            <a class="collapse-item" href="staff/create"><i class="fas fa-plus"></i>  New Teacher</a>
            <a class="collapse-item" href="staff/period"><i class="far fa-bell"></i>  Manage Bells</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      admission module navbar view-->
<!--      account module navbar view-->
 <?php if(in_array('account', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseAccount" aria-expanded="true" aria-controls="collapseAccount">
          <i class="fas fa-file-invoice <?=$settings->side_nav_color;?>"></i>
          <span>Account</span>
        </a>
        <div id="collapseAccount" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <!--<a class="collapse-item" href="account/fee_structure"><i class="fas fa-project-diagram"></i> Fee Structure</a>-->
            <a class="collapse-item" href="account/manage"><i class="fas fa-receipt"></i> Received Fee List</a>
            <a class="collapse-item" href="account/create"><i class="fas fa-receipt"></i> Accept Fee</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      account module navbar view-->
<!--      attendance module navbar view-->
 <?php if(in_array('attendance', $user_permission)): ?>
  <li class="nav-item">
      <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseAttendance" aria-expanded="true" aria-controls="collapseAttendance">
          <i class="fas fa-fw fa-fingerprint <?=$settings->side_nav_color;?>"></i>
          <span>Attendance</span>
        </a>
        <div id="collapseAttendance" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="attendance/create"><i class="fas fa-id-card"></i> Take Attendance</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      attendance module navbar view-->
<!--      resutl module navbar view-->
 <?php if(in_array('results', $user_permission)): ?>
  <li class="nav-item">
      <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseResults" aria-expanded="true" aria-controls="collapseResults">
          <i class="fas fa-certificate <?=$settings->side_nav_color;?>"></i>
          <span>Results</span>
        </a>
        <div id="collapseResults" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="results/manage"><i class="far fa-id-badge"></i> Manage Results</a>
            <a class="collapse-item" href="results/upload_result"><i class="fas fa-upload"></i> Upload Result</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
<!--      resutl module navbar view-->
      <?php if(in_array('group', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseGroups" aria-expanded="true" aria-controls="collapseGroups">
          <i class="fas fa-fw fa-layer-group <?=$settings->side_nav_color;?>"></i>
          <span>Groups</span>
        </a>
        <div id="collapseGroups" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="group/manage"><i class="fas fa-object-group"></i>  Manage Groups </a>
             <a class="collapse-item" href="group/create"><i class="fas fa-plus"></i>  New Group </a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
       <?php if(in_array('users', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseUsers" aria-expanded="true" aria-controls="collapseUsers">
          <i class="fas fa-fw fa-users <?=$settings->side_nav_color;?>"></i>
          <span>Users</span>
        </a>
        <div id="collapseUsers" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="profile/manage"><i class="fas fa-user-tie"></i> Manage Users </a>
             <a class="collapse-item" href="profile/create"><i class="fas fa-plus"></i>  New User </a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
      <?php if(in_array('reports', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseReports" aria-expanded="true" aria-controls="collapseReports">
          <i class="far fa-flag <?=$settings->side_nav_color;?>"></i>
          <span>Attendance Reports</span>
        </a>
        <div id="collapseReports" class="collapse" aria-labelledby="headingReports" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
          <a class="collapse-item" href="attendance/manage"><i class="far fa-calendar-check"></i> Daily Attendance Report</a>
            <a class="collapse-item" href="attendance/monthly"><i class="far fa-calendar-alt"></i> Monthly Attendance Report</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
      <?php if(in_array('settings', $user_permission)): ?>
      <li class="nav-item">
        <a class="nav-link collapsed <?=$settings->side_nav_color;?>" href="#" data-toggle="collapse" data-target="#collapseSettings" aria-expanded="true" aria-controls="collapseSettings">
          <i class="fas fa-tools <?=$settings->side_nav_color;?>"></i>
          <span>Settings</span>
        </a>
        <div id="collapseSettings" class="collapse" aria-labelledby="headingSettings" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="setting/manage"><i class="fas fa-wrench"></i> Setting</a>
          </div>
        </div>
      </li>
       <hr class="sidebar-divider d-none d-md-block">
      <?php endif;?>
         <?php endif;?>
      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
     <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
      <!-- Main Content -->
      <div id="content">
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>
          <div class="cms_buyer">
              <span class="<?=$settings->font_title;?>"><?=$settings->main_title;?>  <?php if(isset($heading)){ echo "| " . $heading;}else{ echo "";} ?></span>
              <a class="dash-reload" href="<?=$uri = $this->uri->segment(1);?>/<?=$uri = $this->uri->segment(2);?>"> <i class="fas fa-redo fa-lg text-primary"></i></a>
          </div>
         <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
            <li class="nav-item dropdown no-arrow d-sm-none">
              <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
              </a>
              <!-- Dropdown - Messages -->
              <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                  <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-sm"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </li>

            <!-- Nav Item - Alerts -->

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
          <?= Modules::run('profile/getProfile') ?>

          </ul>

        </nav>
<?php if(isset($view_area))
{
    $this->load->view($view_module.'/'.$view_area);
}
?>
        </div>
          <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; by <?=$settings->main_title;?> <?=date('Y');?></span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->
      </div>
</div>     
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>
 <?php 
 $developer = "SuniMarAkshraVLErmauTSoMahFTur-%*_DEVLOPER";
$salt = "0123456789httpsmartmarutmsoftmahurkumarmanujaabcdefghijklmnopqrstuwxyzABCDEFGHIJKLMN";
$key = base64_encode($developer.$salt);
 ?>
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="myModal">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Image Manager</h4>
      </div>
      <div class="modal-body">
        <iframe src="assets/filemanager/dialog.php?type=1&field_id=img_name&akey=<?=$key;?>" width="100%" height="500px" frameborder="0"></iframe>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!--for upload section-->
<!--<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="myTabModal">-->
<!--     <div class="modal-dialog modal-lg" role="document">-->
<!--		<div class="modal-content">-->
<!--		<div class="modal-header">-->
<!--			<button type="button" class="close" data-dismiss="modal">×</button>-->
<!--			<h3 class="text-center">File Manager</h3>-->
<!--		</div>-->
<!--			<iframe src="assets/filemanager/dialog.php?type=2&field_id=file_link&akey=<?=$key;?>" width="100%" height="500px" frameborder="0"></iframe>-->
<!--		</div>-->
<!--		</div>-->
<!--	</div>-->
	<!--<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="myPrintModal">-->
 <!--    <div class="modal-dialog modal-lg" role="document">-->
	<!--	<div class="modal-content">-->
	<!--	<div class="modal-header">-->
	<!--		<button type="button" class="close" data-dismiss="modal">×</button>-->
	<!--		<h3 class="text-center">File Manager</h3>-->
	<!--	</div>-->
	<!--		<iframe src="assets/filemanager/dialog.php?type=1&field_id=print_logo&akey=<?=$key;?>" width="100%" height="500px" frameborder="0"></iframe>-->
	<!--	</div>-->
	<!--	</div>-->
	</div>
<!-------------Sesssion Add------->
<div class="spinner" style="display:none">
    <div class="spin_img">
        <img src="img/puzzle.gif" alt="" id="beforeSend">
    </div>
</div>
<?php $computerId = $_SERVER['HTTP_USER_AGENT'];  ?>
<!-- Bootstrap core JavaScript-->
  <!-- Core plugin JavaScript-->
    <!-- <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script> -->
    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>
    <script src="assets/js/cross_check.js"></script>
    <script src="assets/js/chosen.jquery.min.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/ajax_add_edit.js"></script>
    <script src='assets/js/velocity.min.js'></script>
    <script src='assets/js/velocity.ui.min.js'></script>
    <script src="assets/js/index.js"></script>
    <script src="assets/js/admit.js"></script>
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="assets/vendor/datatables/dataTables.buttons.min.js"></script>
    <script src="assets/vendor/datatables/buttons.flash.min.js"></script>
    <script src="assets/vendor/datatables/jszip.min.js"></script>
    <script src="assets/vendor/datatables/pdfmake.min.js"></script>
    <script src="assets/vendor/datatables/vfs_fonts.js"></script>
    <script src="assets/vendor/datatables/buttons.html5.min.js"></script>
    <script src="assets/vendor/datatables/buttons.print.min.js"></script>
    <!-- Page level custom scripts -->
    <script src="assets/js/demo/datatables-demo.js"></script>
</body>
</html>
