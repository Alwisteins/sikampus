<nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
            <li class="nav-item">
                <a href="./index.php?page=dashboard" class="nav-link active">
                  <i class="nav-icon bi bi-house-fill"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
              </li>
              <li class="nav-item menu-open">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-person-fill"></i>
                  <p>
                    Akademik
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./index.php?page=data-mahasiswa" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Mahasiswa</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index.php?page=data-matkul" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Matkul</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index.php?page=data-dosen" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Dosen</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="../logout.php" class="nav-link text-danger">
                  <i class="nav-icon bi bi-box-arrow-left"></i>
                  <p>
                    Logout
                  </p>
                </a>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>