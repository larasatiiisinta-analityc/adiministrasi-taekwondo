<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <!-- /.card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Prestasi</h3>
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
                  <th>No.</th>
                  <th>Nama</th>
                  <th>Nama Kejuaraan</th>
                  <th>Lokasi Kejuaraan</th>
                  <th>Tanggal Kejuaraan</th>
                  <th>Juara</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($conn, "SELECT * FROM prestasi");
                while ($prestasi = mysqli_fetch_array($query)) {
                  $no++;
               ?>
                <tr>
                  <td width='5%'><?php echo $no;?></td>
                  <td><?php echo $prestasi['nama_jejap'];?> </td>
                  <td><?php echo $prestasi['nama_kejuaraan'];?></td>
                  <td><?php echo $prestasi['lokasi_kejuaraan'];?></td>
                  <td><?php echo $prestasi['tanggal'];?></td>
                  <td><?php echo $prestasi['medali'];?></td>
                  <td>
                    <a onclick="hapus_data(<?php echo $prestasi['id'];?>)" class="btn btn-sm btn-danger">Hapus</a>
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
              <h4 class="modal-title">Tambah Data Prestasi</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="get" action="crud/tambahukt_prestasi.php">
            <div class="modal-body">
                <div class="form-row">
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama" name="nama_jejap">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Kejuaraan" name="nama_kejuaraan">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Lokasi" name="lokasi_kejuaraan">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Tanggal" name="tanggal">
                  </div>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect01"  name="medali">
                      <option value=" 1">Juara 1</option>
                      <option value=" 2">Juara 2</option>
                      <option value=" 3">Juara 3</option>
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
      if (result.isConfirmed) {
        window.location=("crud/hapus_data.php?id="+data_id);
      }
    })
  }
</script>