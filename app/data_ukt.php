<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <!-- /.card -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Pendaftaran UKT</h3>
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
                  <th>Nama Peserta</th>
                  <th>No. Register</th>
                  <th>Tempat Lahir</th>
                  <th>Tanggal Lahir</th>
                  <th>Sabuk Sekarang</th>
                  <th>Ambil Sabuk</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 0;
                $query = mysqli_query($conn, "SELECT * FROM form_ukt");
                while ($ukt = mysqli_fetch_array($query)) {
                  $no++;
               ?>
                <tr>
                  <td width='5%'><?php echo $no;?></td>
                  <td><?php echo $ukt['asal_dojang'];?> </td>
                  <td><?php echo $ukt['nama_peserta'];?></td>
                  <td><?php echo $ukt['no_reg'];?></td>
                  <td><?php echo $ukt['tmptlahir'];?></td>
                  <td><?php echo $ukt['tgllahir'];?></td>
                  <td><?php echo $ukt['sabuk_sekarang'];?></td>
                  <td><?php echo $ukt['ambil_sabuk'];?></td>
                  <td>
                    <a onclick="hapus_data(<?php echo $ukt['id_ukt'];?>)" class="btn btn-sm btn-danger">Hapus</a>
                    <a href="index.php?page=editdata-ukt&&id=<?php echo $ukt['id_ukt'];?>" class="btn btn-sm btn-success">Edit</a>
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
              <h4 class="modal-title">Tambah Data UKT</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="get" action="crud/tambahukt_prestasi.php">
            <div class="modal-body">
                <div class="form-row">
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Asal Dojang" name="asal_dojang">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Nama Peserta" name="nama_peserta">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="No.Reg" name="no_reg">
                  </div>
                  <div class="col">
                    <input type="text" class="form-control" placeholder="Tempat Lahir" name="tmptlahir">
                  </div>
                  <div class="col">
                    <input type="date" class="form-control" placeholder="Tanggal Lahir" name="tgllahir">
                  </div>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect02" name="sabuk_sekarang">
                      <option value="Putih">Geup 10</option>
                      <option value="Kuning">Geup 9</option>
                      <option value="Kuning Strip Hijau">Geup 8</option>
                      <option value="Hijau">Geup 7</option>
                      <option value="Hijau Strip Biru">Geup 6</option>
                      <option value="Biru">Geup 5</option>
                      <option value="Biru Strip merah">Geup 4</option>
                    </select>
                  </div>
                  <div class="col">
                    <select class="custom-select" id="inputGroupSelect01"  name="ambil_sabuk">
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
        window.location=("crud/hapus_data.php?id_ukt="+data_id);
      }
    })
  }
</script>