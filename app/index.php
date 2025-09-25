<!DOCTYPE html>
<html lang="en">
<?php
session_start();
if(!$_SESSION['nama_adm']){
  header('Location: ../login.php');
  exit;
}
include('head.php'); ?>
<?php include('../config/koneksi.php'); ?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <?php 
  include('preloader.php');
?>

  <!-- Navbar -->
  <?php 
  include('navbar.php');
?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <?php 
  include('logo.php');
?>
    <!-- Sidebar -->
<?php 
  include('sidebar.php');
?>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
<?php 
  include('content_header.php');
?>
    <!-- /.content-header -->

    <!-- Main content -->
<?php 
if (isset($_GET['page'])){
  if ($_GET['page'] == 'dashboard') {
    include('dashboard.php');
  } 
  else if ($_GET['page'] == 'data-sabeum'){
    include('data_sabeum.php');
 }
  else if ($_GET['page'] == 'data-dojang'){
  include('data_dojang.php');
 }
  else if ($_GET['page'] == 'data-jeja'){
  include('data_jeja.php');
}
  else if ($_GET['page'] == 'data-ukt'){
  include('data_ukt.php');
}
  else if ($_GET['page'] == 'data-prestasi'){
  include('prestasi.php');
}
  else if ($_GET['page'] == 'edit-data'){
  include('crud/edit_data.php');
}
  else if ($_GET['page'] == 'editdata-dojang'){
  include('crud/editdata_dojang.php');
}
  else if ($_GET['page'] == 'editdata-jeja'){
  include('crud/editdata_jeja.php');
} 
  else if ($_GET['page'] == 'editdata-ukt'){
  include('crud/editdata_ukt.php');
}
  else {
    include('dashboard.php');
  }
}
?>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php 
  include('footer.php');
?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
</body>
</html>
