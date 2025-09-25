<?php
include('../../config/koneksi.php');

if (isset($_GET['no_kukiwon'])) {
    // Process sabeum form
    $id=$_GET['id_sabeum'];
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
    "UPDATE sabeum SET no_kukiwon='$nokukiwon', nama_sabeum='$namasbm', alamat_sabeum='$alamatsbm',
    tlp_sabeum='$nohp', tmptlahir_sabeum='$tempatlahir', tgllahir_sabeum='$date', jk_sabeum='$jksabeum', sabuk_sabeum='$sabuks' WHERE id_sabeum='$id'");
header('location: ../index.php?page=data-sabeum');

} elseif (isset($_GET['nama_dojang'])) {
    // Process dojang form
    $idd=$_GET['id_dojang'];
    $namadojang = $_GET['nama_dojang'];
    $namapelatih = $_GET['nama_pelatih'];
    $lokasi = $_GET['lokasi'];

    $querydojang = mysqli_query($conn, 
            "UPDATE dojang SET nama_dojang='$namadojang', nama_pelatih='$namapelatih', lokasi='$lokasi' WHERE id_dojang='$idd'");
    header('location: ../index.php?page=data-dojang ');
}
 elseif (isset($_GET['asal_dojang'])) {
    $idukt=$_GET['id_ukt'];
    $asdo=$_GET['asal_dojang'];
    $namap=$_GET['nama_peserta'];
    $noreg=$_GET['no_reg'];
    $tmptl=$_GET['tmptlahir'];
    $tgll=$_GET['tgllahir'];
    $sabks=$_GET['sabuk_sekarang'];
    $ambil=$_GET['ambil_sabuk'];
    
    $query = mysqli_query($conn, 
    "UPDATE form_ukt SET asal_dojang='$asdo', nama_peserta='$namap', no_reg='$noreg', tmptlahir='$tmptl', tgllahir='$tgll', 
    sabuk_sekarang='$sabks', ambil_sabuk='$ambil' WHERE id_ukt='$idukt'");
    header('location: ../index.php?page=data-ukt ');
}
 elseif (isset($_POST['nama_jeja'])) {
    // Process jeja form
    $idj=$_POST['id_jeja'];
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
    $file_tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($file_tmp, '../foto/' . $namafile);
    $queryj = mysqli_query($conn, 
            "UPDATE jeja SET tempatdojang='$dojang', nama_jeja='$namaj', tempatlahir_jeja='$tmptlahir', tgllahir_jeja='$date', jk_jeja='$jkjeja', 
            alamat_jeja='$alamatj', tlp_jeja='$notlp', sabuk_jeja='$sabukj', foto='$namafile' WHERE id_jeja='$idj'");
    header('location: ../index.php?page=data-jeja ');
}

?>