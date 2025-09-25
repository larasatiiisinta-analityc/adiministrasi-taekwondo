<section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <?php
          include("../config/koneksi.php");
          $query = mysqli_query($conn, "SELECT count(id_sabeum) AS jmlsabeum FROM sabeum");
          $view = mysqli_fetch_array($query);
               // Query untuk Dojang
          $query_dojang = mysqli_query($conn, "SELECT count(id_dojang) AS jml_dojang FROM dojang");
          $view_dojang = mysqli_fetch_array($query_dojang);
          
          // Query untuk Jeja
          $query_jeja = mysqli_query($conn, "SELECT count(id_jeja) AS jml_jeja FROM jeja");
          $view_jeja = mysqli_fetch_array($query_jeja);
          
          // Query for form_ukt
          $query_form_ukt = mysqli_query($conn, "SELECT count(id_ukt) AS jmlpendaftar FROM form_ukt");
          $view_form_ukt = mysqli_fetch_array($query_form_ukt);
          
          // Query for prestasi
          $query_prestasi = mysqli_query($conn, "SELECT count(id) AS jml_prestasi FROM prestasi");
          $view_prestasi = mysqli_fetch_array($query_prestasi);
        ?>
        <div class="row" id="livereport">
         <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-dark">
              <div class="inner text-center">
                <h3><?php echo $view['jmlsabeum'];?></h3>
                <p>Sabuk Hitam</p>
              </div>
              </div>
            </div>
          <!-- ./col -->
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner text-center">
              <h3><?php echo $view_dojang['jml_dojang'];?></h3>
              <p>Dojang</p>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner text-center">
              <h3><?php echo $view_jeja['jml_jeja'];?></h3>
              <p>Anggota</p>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-6 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner text-center">
              <h3><?php echo $view_form_ukt['jmlpendaftar'];?></h3>
              <p>Peserta UKT</p>
              </div>
          </div>
        </div>
        <div class="col-lg-6 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
          <div class="inner text-center">
            <h3><?php echo $view_prestasi['jml_prestasi'];?></h3>
            <p>Prestasi</p>
          </div>
        </div>
      </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>