<?php 
$id=$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM sabeum WHERE id_sabeum='$id'");
$view= mysqli_fetch_array($query);
?>
<section class="content">
  <div class="container-fluid"></div>
        <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Edit Data Sabeum</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method='get' action="crud/update_data.php">
                  <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group">
                        <label>No Kukkiwon</label>
                        <input type="text" class="form-control" placeholder="No. Kukkiwon" name='no_kukiwon' value="<?php echo $view['no_kukiwon'];?>" readonly>
                        <input type="text" class="form-control" placeholder="No. Kukkiwon" name='id_sabeum' value="<?php echo $view['id_sabeum'];?>" hidden>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" placeholder="Nama" name='nama_sabeum' value="<?php echo $view['nama_sabeum'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" class="form-control" placeholder="Alamat" name='alamat_sabeum' value="<?php echo $view['alamat_sabeum'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" class="form-control" placeholder="No. HP" name='tlp_sabeum' value="<?php echo $view['tlp_sabeum'];?>">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" class="form-control" placeholder="Tempat Lahir" name='tmptlahir_sabeum' value="<?php echo $view['tmptlahir_sabeum'];?>" readonly>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="form-control" placeholder="dd-mm-YYYY" name='tgllahir_sabeum' value="<?php echo $view['tgllahir_sabeum'];?>" readonly>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select class="custom-select" id="inputGroupSelect02" name="jk_sabeum">
                            <option value="<?php echo $view['jk_sabeum'];?>" selected><?php echo $view['jk_sabeum'];?></option>
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tingkatan Sabuk</label>
                        <select class="custom-select" id="inputGroupSelect01"  name="sabuk_sabeum">
                            <option value="Dan 1">Dan 1</option>
                            <option value="Dan 2">Dan 2</option>
                            <option value="Dan 3">Dan 3</option>
                        </select>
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
