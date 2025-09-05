<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <?php include('logo.php'); ?>
        <!--end::Sidebar Brand-->
        <div class="user-panel ps-4 mt-3 d-flex align-items-center">
          <div class="image">
            <img src="./assets/img/user-icon.png"
                class="rounded-circle" 
                style="width:40px; height:40px; object-fit:cover;" 
                alt="User Image">
          </div>
          <div class="info ms-2">
          <a href="#" 
       class="d-block fw-semibold text-decoration-none text-white"
       style="font-size:16px;">
       <?php echo $_SESSION['name'] . " | " . $_SESSION['level']; ?>
    </a>
          </div>
        </div>
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
        <?php 
        if (isset($_SESSION['level'])) {
          if ($_SESSION['level'] == 'superadmin') {
            include('menus/superadmin.php');
          }
          else if ($_SESSION['level'] == 'operator') {
            include('menus/operator.php');
          }
        }
        ?>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>