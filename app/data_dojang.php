<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <!-- /.card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Dojang</h3>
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
                  <th>Nama Dojang</th>
                  <th>Nama Pelatih</th>
                  <th>Lokasi Dojang</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $queryd = mysqli_query($conn, "SELECT * FROM dojang");
                while ($dojang = mysqli_fetch_array($queryd)) {
                  $no++;
               ?>
                <tr>
                  <td width='5%'><?php echo $no;?></td>
                  <td><?php echo $dojang['nama_dojang'];?> </td>
                  <td><?php echo $dojang['nama_pelatih'];?></td>
                  <td><?php echo $dojang['lokasi'];?></td>
                  <td>
                    <a onclick="hapus_data(<?php echo $dojang['id_dojang'];?>)" class="btn btn-sm btn-danger">Hapus</a>
                    <a href="index.php?page=editdata-dojang&&id=<?php echo $dojang['id_dojang'];?>" class="btn btn-sm btn-success">Edit</a>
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
        <!-- Tambah Data Dojang -->
<div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Data Dojang</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="get" action="crud/tambah_data.php">
            <div class="modal-body">
                <div class="form-row">
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama Dojang" name="nama_dojang">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama Pelatih" name="nama_pelatih">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Lokasi" name="lokasi">
                  </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              <button type="submit" name='submit_dojang' class="btn btn-primary">Save changes</button>
            </div>
          </div>
          </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<script>
  function hapus_data(data_id){
  // window.location=("crud/hapus_data.php?id_dojang="+data_id);
      Swal.fire({
      title: 'Yakin data akan dihapus?',
      showCancelButton: true,
      confirmButtonText: 'Hapus',
      confirmButtonColor: 'red'
    }).then((result) => {
      /* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) {
        window.location=("crud/hapus_data.php?id_dojang="+data_id);
      }
    })
  }
</script>