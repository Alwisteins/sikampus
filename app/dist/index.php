<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <?php
    session_start();
    if (!$_SESSION['name'] | !$_SESSION['level']) {
      header('Location: ../../index.php?session=expired');
    }
    include('../../konf/koneksi.php');
?>
  <?php include('header.php'); ?>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php include('navbar.php'); ?>
      <!--end::Header-->
      <!--begin::Sidebar-->
     <?php include('sidebar.php'); ?>
      <!--end::Sidebar-->
      <!--begin::App Main-->
     <?php 
      if(isset($_GET['page'])) {
        if ($_GET['page'] == 'dashboard') {
          include('dashboard.php');
        } else if ($_GET['page'] == 'data-mahasiswa') {
          include('data_mahasiswa.php');
        } else {
          include('not_found.php');
        }
      } else {
        include('dashboard.php');
      }
      ?>
      <!--end::App Main-->
      <!--begin::Footer-->
    <?php include('footer.php'); ?>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
  
  </body>
  <!--end::Body-->
</html>
