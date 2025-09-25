<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-16">
        <!-- /.card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Sabeum</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-lg">
                  Tambah Data
            </button>
            <br/>
            <br/>
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>No. Kukkiwon</th>
                  <th>Nama</th>
                  <th>Alamat</th>
                  <th>No. HP</th>
                  <th>Tempat Lahir</th>
                  <th>Tanggal Lahir</th>
                  <th>Jenis Kelamin</th>
                  <th>Tingkatan Sabuk</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($conn, "SELECT * FROM sabeum");
                while ($sbm = mysqli_fetch_array($query)) {
                  $no++;
               ?>
                <tr>
                  <td width='5%'><?php echo $no;?></td>
                  <td><?php echo $sbm['no_kukiwon'];?> </td>
                  <td><?php echo $sbm['nama_sabeum'];?></td>
                  <td><?php echo $sbm['alamat_sabeum'];?></td>
                  <td><?php echo $sbm['tlp_sabeum'];?></td>
                  <td><?php echo $sbm['tmptlahir_sabeum'];?></td>
                  <td><?php echo date("d-m-Y",strtotime($sbm['tgllahir_sabeum']));?></td>
                  <td><?php echo $sbm['jk_sabeum'];?></td>
                  <td><?php echo $sbm['sabuk_sabeum'];?></td>
                  <td>
                    <a onclick="hapus_data(<?php echo $sbm['id_sabeum'];?>)" class="btn btn-sm btn-danger">Hapus</a>
                    <a href="index.php?page=edit-data&&id=<?php echo $sbm['id_sabeum'];?>" class="btn btn-sm btn-success">Edit</a>
                  </td> 
                </tr>
                <?php }?>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</section>
      <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Sabeum</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="get" action="crud/tambah_data.php">
            <div class="modal-body">
                <div class="form-row">
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nomor Kukkiwon" name="no_kukiwon">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama" name="nama_sabeum">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Alamat" name="alamat_sabeum">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="No HP" name="tlp_sabeum">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Tempat Lahir" name="tmptlahir_sabeum">
                  </div>
                  <div class="col">
                    <input type="date" class="form-control" placeholder="Tanggal Lahir" name="tgllahir_sabeum">
                  </div>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect02" name="jk_sabeum">
                      <option value="Laki-Laki">Laki-Laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect01"  name="sabuk_sabeum">
                      <option value="Dan 1">Dan 1</option>
                      <option value="Dan 2">Dan 2</option>
                      <option value="Dan 3">Dan 3</option>
                    </select>
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </div>
          </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<script>
  function hapus_data(data_id){
      Swal.fire({
      title: 'Yakin data akan dihapus?',
      showCancelButton: true,
      confirmButtonText: 'Hapus',
      confirmButtonColor: 'red'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location=("crud/hapus_data.php?id_sabeum="+data_id);
      }
    })
  }
</script>