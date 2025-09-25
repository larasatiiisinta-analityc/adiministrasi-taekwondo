<?php 
$id=$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM form_ukt WHERE id_ukt='$id'");
$view= mysqli_fetch_array($query);
?>
<section class="content">
  <div class="container-fluid"></div>
        <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Edit Data UKT</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method='get' action="crud/update_data.php">
                  <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group">
                        <label>Dojang</label>
                        <input type="text" class="form-control" placeholder="Asal Dojang" name='asal_dojang' value="<?php echo $view['asal_dojang'];?>" readonly>
                        <input type="text" class="form-control" placeholder="Asal Dojang" name='id_ukt' value="<?php echo $view['id_ukt'];?>" hidden>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Nama Peserta</label>
                        <input type="text" class="form-control" placeholder="Nama Peserta" name='nama_peserta' value="<?php echo $view['nama_peserta'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>No. Reg</label>
                        <input type="text" class="form-control" placeholder="No. Register" name='no_reg' value="<?php echo $view['no_reg'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" class="form-control" placeholder="Tempat Lahir" name='tmptlahir' value="<?php echo $view['tmptlahir'];?>">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="text" class="form-control" placeholder="Tanggal Lahir" name='tgllahir' value="<?php echo $view['tgllahir'];?>" readonly>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Sabuk Sekarang</label>
                        <select class="custom-select" id="inputGroupSelect01" name="sabuk_sekarang">
                            <option value="Putih">Geup 10</option>
                            <option value="Kuning">Geup 9</option>
                            <option value="Kuning Strip Hijau">Geup 8</option>
                            <option value="Hijau">Geup 7</option>
                            <option value="Hijau Strip Biru">Geup 6</option>
                            <option value="Biru">Geup 5</option>
                            <option value="Biru Strip merah">Geup 4</option>
                        </select>                      
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Ambil Sabuk</label>
                        <select class="custom-select" id="inputGroupSelect01" name="ambil_sabuk">
                            <option value="Putih">Geup 10</option>
                            <option value="Kuning">Geup 9</option>
                            <option value="Kuning Strip Hijau">Geup 8</option>
                            <option value="Hijau">Geup 7</option>
                            <option value="Hijau Strip Biru">Geup 6</option>
                            <option value="Biru">Geup 5</option>
                            <option value="Biru Strip merah">Geup 4</option>
                            <option value="Merah">Geup 3</option>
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
