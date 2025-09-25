<!-- Edit-data Dojang -->
<?php 
$id=$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM dojang WHERE id_dojang='$id'");
$view= mysqli_fetch_array($query);
?>
<section class="content">
  <div class="container-fluid"></div>
        <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Edit Data Dojang</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method='get' action="crud/update_data.php">
                  <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group">
                        <label>Nama Dojang</label>
                        <input type="text" class="form-control" placeholder="Nama Dojang" name='nama_dojang' value="<?php echo $view['nama_dojang'];?>">
                        <input type="text" class="form-control" placeholder="Nama Dojang" name='id_dojang' value="<?php echo $view['id_dojang'];?>" hidden>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Nama Pelatih</label>
                        <input type="text" class="form-control" placeholder="Nama Pelatih" name='nama_pelatih' value="<?php echo $view['nama_pelatih'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Lokasi Dojang</label>
                        <input type="text" class="form-control" placeholder="Lokasi" name='lokasi' value="<?php echo $view['lokasi'];?>">
                      </div>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-sm btn-info">Simpan</button>
                </form>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
</section>