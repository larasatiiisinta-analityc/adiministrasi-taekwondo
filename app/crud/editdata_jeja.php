<!-- EDIT DATA JEJA -->
<?php 
$id=$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM jeja WHERE id_jeja='$id'");
$view= mysqli_fetch_array($query);
?>
<section class="content">
  <div class="container-fluid"></div>
        <div class="card card-warning">
              <div class="card-header">
                <h3 class="card-title">Edit Data Jeja</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <form method='post' action="crud/update_data.php" enctype="multipart/form-data">
                  <div class="row">
                  <div class="col-sm-6">
                      <div class="form-group">
                        <label>Dojang</label>
                        <input type="text" class="form-control" placeholder="Dojang" name='tempatdojang' value="<?php echo $view['tempatdojang'];?>" readonly>
                        <input type="text" class="form-control" placeholder="Dojang" name='id_jeja' value="<?php echo $view['id_jeja'];?>" hidden>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" placeholder="Nama" name='nama_jeja' value="<?php echo $view['nama_jeja'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" class="form-control" placeholder="Tempat Lahir" name='tempatlahir_jeja' value="<?php echo $view['tempatlahir_jeja'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <!-- text input -->
                      <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" class="form-control" name='tgllahir_jeja' value="<?php echo $view['tgllahir_jeja'];?>"readonly>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Jenis Kelamin</label>
                          <select class="custom-select" id="inputGroupSelect02" name="jk_jeja">
                            <option value="<?php echo $view['jk_jeja'];?>" selected><?php echo $view['jk_jeja'];?></option>
                          </select>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" class="form-control" placeholder="Alamat" name='alamat_jeja' value="<?php echo $view['alamat_jeja'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" class="form-control" placeholder="No. HP" name='tlp_jeja' value="<?php echo $view['tlp_jeja'];?>">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label>Tingkatan Sabuk</label>
                        <select class="custom-select" id="inputGroupSelect01"  name="sabuk_jeja">
                            <option value="Putih">Geup 10</option>
                            <option value="Kuning">Geup 9</option>
                            <option value="Kuning Strip Hijau">Geup 8</option>
                            <option value="Hijau">Geup 7</option>
                            <option value="Hijau Strip Biru">Geup 6</option>
                            <option value="Biru">Geup 5</option>
                            <option value="Biru Strip merah">Geup 4</option>
                            <option value="Merah">Geup 3</option>
                            <option value="Merah Strip 1 Hitam">Geup 2</option>
                            <option value="Merah Strip 2 Hitam">Geup 1</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label" for="customFile">Upload Foto</label>
                        <input type="file" name='foto'class="form-control" id="customFile" />
                    </div>
                    </div>
                    <br/>
                    <img src="foto/<?php echo $view['foto'];?>" width="150px">    
                  <button type="submit" class="btn btn-sm btn-info">Simpan</button>
                </form>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
</section>