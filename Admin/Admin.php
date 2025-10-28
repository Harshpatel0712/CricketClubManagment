<?php 
session_start();
if(isset($_SESSION['admin']))
{

//include("../App_Code/DBFunctions.php");
//$db=new DBFunction();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>CricketClub Managment - Admin</title>
<!-- Custom fonts for this template-->
<link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<!-- Custom styles for this template-->
<link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body  id="page-top">
<form method="post" enctype="multipart/form-data">
  <!-- Page Wrapper -->
  <div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
      <div class="sidebar-brand-icon rotate-n-15"> <i class="fas fa-baseball-ball"></i> </div>
      <div class="sidebar-brand-text mx-3">Cricket Club <small>Managment</small></div>
      </a>
      <!-- Divider -->
      <hr class="sidebar-divider my-0">
      <!-- Nav Item - Dashboard -->
      <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_Dashboard.php"> <i class="fas fa-fw fa-tachometer-alt"></i> <span>Dashboard</span></a> </li>
        <!-- Divider -->
      <hr class="sidebar-divider">
      <div class="sidebar-heading"> Users Management </div>
      <!-- Nav Item - Utilities Collapse Menu -->
      <li class="nav-item"> <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#usersManagment" aria-expanded="true" aria-controls="collapseUtilities"> <i class="fas fa-fw fa-wrench"></i> <span>Users Managment</span> </a>
        <div id="usersManagment" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Users</h6>
            <a class="collapse-item" href="Admin.php?page=A_UsersList.php&User=Coach&type=3">Coach</a> 
            <a class="collapse-item" href="Admin.php?page=A_UsersList.php&User=Student&type=2">Students</a>
             <a class="collapse-item" href="Admin.php?page=A_UsersList.php&User=NormalUser&type=4">Normal Users</a> 
        </div>
      </li>
       <!-- Divider -->
      <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_GroundBookingList.php"> <i class="fas fa-fw fa-basketball-ball"></i> <span>Ground Booking</span></a> </li>
     <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_BatchRegistrationList.php"> <i class="fas fa-fw fa-file"></i> <span>Batch Registration</span></a> </li>
      <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_ContactList.php"> <i class="fas fa-fw fa-envelope"></i> <span>Inquiries</span></a> </li>
      <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_FeedBackList.php"> <i class="fas fa-fw fa-envelope-open-text"></i> <span>Feedbacks</span></a> </li>
     
      <!-- Divider -->
      <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_FAQsList.php"> <i class="fas fa-fw fa-question"></i> <span>FAQ's Management</span></a> </li>
     <hr class="sidebar-divider">
       <li class="nav-item"> <a class="nav-link" href="Admin.php?page=A_GalleryList.php"> <i class="fas fa-fw fa-images"></i> <span>Gallery</span></a> </li>
     
      <hr class="sidebar-divider">
      <!-- Heading -->
      <div class="sidebar-heading"> Site Managment </div>
      <!-- Nav Item - Pages Collapse Menu -->
      <!-- Nav Item - Utilities Collapse Menu -->
      <li class="nav-item"> <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities"> <i class="fas fa-fw fa-wrench"></i> <span>Masters Entry</span> </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Site Basic Entry:</h6>
            <a class="collapse-item" href="Admin.php?page=A_SportTypeList.php">Sport Type</a> 
           <!-- <a class="collapse-item" href="Admin.php?page=A_SportSubTypeList.php">Sport Sub Type</a>-->
              
             <a class="collapse-item" href="Admin.php?page=A_BatchTypeList.php">Batch Type</a>
             <a class="collapse-item" href="Admin.php?page=A_BatchTimeList.php">Batch Time</a> 
             <a class="collapse-item" href="Admin.php?page=A_BatchFeesList.php">Batch Fees Managment</a>
             <a class="collapse-item" href="Admin.php?page=A_GroundBookingForList.php">Ground Booking For</a>
             <a class="collapse-item" href="Admin.php?page=A_GroundBookingPricingList.php">Ground Booking Pricing</a>
        </div>
      </li>
      <!-- Nav Item - Tables -->
      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">
      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button type="button" class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>
    <!-- End of Sidebar -->
    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
      <!-- Main Content -->
      <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" type="button" class="btn btn-link d-md-none rounded-circle mr-3"> <i class="fa fa-bars"></i> </button>
          <!-- Topbar Search -->
         
          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">
            
           <li class="nav-item">
           <a class="nav-link" href="Logout.php" data-toggle="modal" data-target="#logoutModal"> <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout </a> 
           </li>
            <div class="topbar-divider d-none d-sm-block"></div>
            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow"> 
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <span class="mr-2 d-none d-lg-inline text-gray-600 small">Welcome Admin</span> <img class="img-profile rounded-circle" src="img/user.png"> </a>
              <!-- Dropdown - User Information -->
              
              
            </li>
          </ul>
        </nav>
        <!-- End of Topbar -->
        <!-- Begin Page Content -->
        <div class="container-fluid">
          <!-- Page Heading -->
          <?php 
					if(isset($_REQUEST['page']))
					{
						include($_REQUEST['page']);
					}
					else
					{
						include("A_Dashboard.php");
					}
					
					?>
        </div>
        <!-- /.container-fluid -->
      </div>
      <!-- End of Main Content -->
      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto"> <span>Copyright &copy; Your Website 2019</span> </div>
        </div>
      </footer>
      <!-- End of Footer -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->
  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top"> <i class="fas fa-angle-up"></i> </a>
  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">×</span> </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="login.php">Logout</a> </div>
      </div>
    </div>
  </div>
  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>
</form>
</body>
</html>
<?php 
}
else
{
	header("Location:Login.php");
}
?>