<?php
include('../../config/koneksi.php');

if (isset($_GET['no_kukiwon'])) {
    // Process sabeum form
    $nokukiwon = $_GET['no_kukiwon'];
    $namasbm = $_GET['nama_sabeum'];
    $alamatsbm = $_GET['alamat_sabeum'];
    $nohp = $_GET['tlp_sabeum'];
    $tempatlahir = $_GET['tmptlahir_sabeum'];
    $tgllahir = $_GET['tgllahir_sabeum'];
    $date = date("Y-m-d", strtotime($tgllahir));
    $jksabeum = $_GET['jk_sabeum'];
    $sabuks = $_GET['sabuk_sabeum'];

    $query = mysqli_query($conn, 
            "INSERT INTO sabeum (id_sabeum, no_kukiwon, nama_sabeum, alamat_sabeum, tlp_sabeum, tmptlahir_sabeum, tgllahir_sabeum, jk_sabeum, sabuk_sabeum)
             VALUES('', '$nokukiwon', '$namasbm', '$alamatsbm', '$nohp', '$tempatlahir', '$date', '$jksabeum', '$sabuks')");
    header('location: ../index.php?page=data-sabeum ');
} elseif (isset($_GET['nama_dojang'])) {
    // Process dojang form
    $namadojang = $_GET['nama_dojang'];
    $namapelatih = $_GET['nama_pelatih'];
    $lokasi = $_GET['lokasi'];

    $querydojang = mysqli_query($conn, 
            "INSERT INTO dojang (id_dojang, nama_dojang, nama_pelatih, lokasi)
             VALUES('', '$namadojang', '$namapelatih', '$lokasi')");
    header('location: ../index.php?page=data-dojang ');
} elseif (isset($_POST['nama_jeja'])) {
    // Process jeja form
    $dojang = $_POST['tempatdojang'];
    $namaj = $_POST['nama_jeja'];
    $tmptlahir = $_POST['tempatlahir_jeja'];
    $tgllahir = $_POST['tgllahir_jeja'];
    $date = date("Y-m-d", strtotime($tgllahir));
    $jkjeja = $_POST['jk_jeja'];
    $alamatj = $_POST['alamat_jeja'];
    $notlp = $_POST['tlp_jeja'];
    $sabukj = $_POST['sabuk_jeja'];

    $namafile = $_FILES['foto']['name'];
    $filetmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($filetmp, '../foto/' . $namafile);
    $queryj = mysqli_query($conn, 
            "INSERT INTO jeja (id_jeja, tempatdojang, nama_jeja, tempatlahir_jeja, tgllahir_jeja, jk_jeja, alamat_jeja, tlp_jeja, sabuk_jeja, foto)
             VALUES('', '$dojang', '$namaj', '$tmptlahir', '$date', '$jkjeja', '$alamatj', '$notlp', '$sabukj', '$namafile')");
    header('location: ../index.php?page=data-jeja ');
}
?>