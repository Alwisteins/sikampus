<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="card mb-4">
                  <div class="px-4 pt-4 d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Mahasiswa</h3>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                     Tambah Mahasiswa
                    </button>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th style="width: 3%">No</th>
                          <th>Nama</th>
                          <th>Nim</th>
                          <th>Jurusan</th>
                          <th>Semester</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                          $no = 0;
                          $result = mysqli_query($koneksi, "SELECT * FROM tb_mahasiswa");
                          while ($mhs = mysqli_fetch_array($result)){
                            $no++;
                        ?>
                        <tr class="align-middle">
                          <td><?php echo $no ?></td>
                          <td><?php echo $mhs['nama'] ?></td>
                          <td><?php echo $mhs['nim'] ?></td>
                          <td><?php echo $mhs['jurusan'] ?></td>
                          <td><?php echo $mhs['semester'] ?></td>
                          <td>
                            <button class="btn btn-danger" onclick="hapusData(<?php echo $mhs['id']; ?>)">Hapus</button>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $mhs['id']; ?>">Edit</button>
                            <!-- Edit Modal -->
                            <div class="modal fade" id="edit-<?php echo $mhs['id']; ?>" tabindex="-1" aria-labelledby="editModal" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Mahasiswa</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <form method="post" action="../edit/edit_data.php" enctype="multipart/form-data">
                                    <div class="modal-body">
                                      <input type="hidden" name="id" value="<?php echo $mhs['id']; ?>">
                                      <div class="d-flex flex-column align-items-center mb-3">
                                        <img src="../foto/<?php echo $mhs['foto'] ?>" width="100" class="rounded mb-3" alt="">
                                        <label>Upload Foto</label>
                                        <input type="file" class="form-control w-50 mt-3" id="foto" name="foto" />
                                      </div>
                                      <div class="d-flex gap-3 mb-3">
                                        <div style="width: 60%;">
                                          <label for="nama" class="form-label">Nama</label>
                                          <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $mhs['nama'] ?>">
                                        </div>
                                        <div style="width: 40%;">
                                          <label class="form-label">NIM</label>
                                          <input type="text" class="form-control w-full" id="nim" name="nim" value="<?php echo $mhs['nim'] ?>">
                                        </div>
                                      </div>
                                      <div class="d-flex gap-3 mb-3">
                                        <div style="width: 60%;">
                                          <label class="form-label">Jurusan</label>
                                          <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?php echo $mhs['jurusan'] ?>">
                                        </div>
                                        <div style="width: 40%;">
                                          <label class="form-label">Semester</label>
                                          <select class="form-select" id="semester" name="semester" value="<?php echo $mhs['semester'] ?>">
                                            <?php for ($i = 1; $i <= 8; $i++) { ?>
                                              <option value="<?php echo $i; ?>" <?php echo $mhs['semester'] == $i ? 'selected' : '' ?> >
                                                <?php echo $i ?>
                                              </option>
                                            <?php } ?>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                      <button type="submit" class="btn btn-success">Edit</button>
                                    </div>
                                  </form>
                                </div>
                              </div>
                            </div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#view-<?php echo $mhs['id']; ?>">View</button>
                             <!-- View Modal -->
                             <div class="modal fade" id="view-<?php echo $mhs['id']; ?>" tabindex="-1" aria-labelledby="editModal" aria-hidden="true">
                              <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Mahasiswa</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                    <div class="modal-body">
                                      <div class="d-flex justify-content-center">
                                        <img src="../foto/<?php echo $mhs['foto'] ?>" width="100" class="mt-3 rounded" alt="">
                                      </div>
                                      <div class="d-flex gap-3 mb-3">
                                        <div style="width: 60%;">
                                          <label for="nama" class="form-label">Nama</label>
                                          <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $mhs['nama'] ?>" disabled>
                                        </div>
                                        <div style="width: 40%;">
                                          <label class="form-label">NIM</label>
                                          <input type="text" class="form-control w-full" id="nim" name="nim" value="<?php echo $mhs['nim'] ?>" disabled>
                                        </div>
                                      </div>
                                      <div class="d-flex gap-3 mb-3">
                                        <div style="width: 60%;">
                                          <label class="form-label">Jurusan</label>
                                          <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?php echo $mhs['jurusan'] ?>" disabled>
                                        </div>
                                        <div style="width: 40%;">
                                          <label class="form-label">Semester</label>
                                          <input type="text" class="form-control" id="semester" name="semester" value="<?php echo $mhs['semester'] ?>" disabled>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="modal-footer d-flex justify-content-center">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer clearfix">
                    <ul class="pagination pagination-sm m-0 float-end">
                      <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                      <li class="page-item"><a class="page-link" href="#">1</a></li>
                      <li class="page-item"><a class="page-link" href="#">2</a></li>
                      <li class="page-item"><a class="page-link" href="#">3</a></li>
                      <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                    </ul>
                  </div>
            </div>
            <!-- /.row (main row) -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
<!-- Add Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Mahasiswa</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="get" action="../add/tambah_data.php">
      <div class="modal-body">
        <div class="d-flex flex-column align-items-center mb-3">
          <img id="preview" src="" width="100" class="rounded mb-3" alt="">
          <label>Upload Foto</label>
          <input type="file" class="form-control w-50 mt-3" id="foto" name="foto" onchange="previewGambar(event)" />
        </div>
        <div class="d-flex gap-3 mb-3">
          <div style="width: 60%;">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama">
          </div>
          <div style="width: 40%;">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control w-full" id="nim" name="nim">
          </div>
        </div>
        <div class="d-flex gap-3 mb-3">
          <div style="width: 60%;">
            <label class="form-label">Jurusan</label>
            <input type="text" class="form-control" id="jurusan" name="jurusan">
          </div>
          <div style="width: 40%;">
            <label class="form-label">Semester</label>
            <select class="form-select" id="semester" name="semester">
              <option value="1" selected>1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
            </select>
        </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah</button>
      </div>
    </div>
    </form>
  </div>
</div>
<script>
  const previewGambar = (event) => {
    const file = event.target.files[0];
    const previewImg = document.getElementById("preview");

    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        previewImg.src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  }
  const hapusData = (id) => {
    Swal.fire({
      title: "Apakah kamu yakin?",
      text: "Data yang dihapus tidak bisa dikembalikan!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "red",
      confirmButtonText: "Hapus"
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "../delete/hapus_data.php?id=" + id;
      }
    });
  }
</script>