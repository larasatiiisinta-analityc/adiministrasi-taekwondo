<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-13">
        <!-- /.card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Jeja</h3>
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
                  <th>Dojang</th>
                  <th>Nama</th>
                  <th>Tempat Lahir</th>
                  <th>Tanggal Lahir</th>
                  <th>Jenis Kelamin</th>
                  <th>Alamat</th>
                  <th>No. HP</th>
                  <th>Sabuk</th>
                  <th>Foto</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $queryj = mysqli_query($conn, "SELECT * FROM jeja");
                while ($jeja = mysqli_fetch_array($queryj)) {
                  $no++;
               ?>
                <tr>
                  <td width='5%'><?php echo $no;?></td>
                  <td><?php echo $jeja['tempatdojang'];?> </td>
                  <td><?php echo $jeja['nama_jeja'];?></td>
                  <td><?php echo $jeja['tempatlahir_jeja'];?></td>
                  <td><?php echo date("d-m-Y",strtotime($jeja['tgllahir_jeja']));?></td>
                  <td><?php echo $jeja['jk_jeja'];?></td>
                  <td><?php echo $jeja['alamat_jeja'];?></td>
                  <td><?php echo $jeja['tlp_jeja'];?></td>
                  <td><?php echo $jeja['sabuk_jeja'];?></td>
                  <td><?php echo $jeja['foto'];?></td>
                  <td>
                    <a onclick="hapus_data(<?php echo $jeja['id_jeja'];?>)" class="btn btn-sm btn-danger">Hapus</a>
                    <a href="index.php?page=editdata-jeja&&id=<?php echo $jeja['id_jeja'];?>" class="btn btn-sm btn-success">Edit</a>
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
              <h4 class="modal-title">Tambah Data Jeja</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" action="crud/tambah_data.php" enctype="multipart/form-data">
             <div class="modal-body">
                <div class="form-group">
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Dojang" name="tempatdojang">
                  </div>
                  <br/>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama" name="nama_jeja">
                  </div>
                  <br/>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Tempat Lahir" name="tempatlahir_jeja">
                  </div>
                  <br/>
                  <div class="col">
                    <input type=date class="form-control" placeholder="Tanggal Lahir" name="tgllahir_jeja">
                  </div>
                  <br/>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect02" name="jk_jeja">
                      <option value="Laki-Laki">Laki-Laki</option>
                      <option value="Perempuan">Perempuan</option>
                    </select>
                  </div>
                  <br/>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Alamat" name="alamat_jeja">
                  </div>
                  <br/>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="No. HP" name="tlp_jeja">
                  </div>
                  <br/>
                  <div class="col">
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
                  <br/>
                  <div class="col">
                    <input type="file" name='foto'class="form-control" id="customFile" />
                  </div>
                </div>
                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  <button type="submit"  class="btn btn-primary">Save changes</button>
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
        window.location=("crud/hapus_data.php?id_jeja="+data_id);
      }
    })
  }
</script>