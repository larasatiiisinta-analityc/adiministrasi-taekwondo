<?php
include('../../config/koneksi.php');

if (isset($_GET['nama_jejap'])) {
    $nama=$_GET['nama_jejap'];
    $namak=$_GET['nama_kejuaraan'];
    $lkjuara=$_GET['lokasi_kejuaraan'];
    $tgl=$_GET['tanggal'];
    $medal=$_GET['medali'];
    
    $query = mysqli_query($conn, 
    "INSERT INTO prestasi (id, nama_jejap, nama_kejuaraan, lokasi_kejuaraan, tanggal, medali)
     VALUES('', '$nama', '$namak', '$lkjuara', '$tgl', '$medal')");
    header('location: ../index.php?page=data-prestasi ');
} elseif (isset($_GET['asal_dojang'])) {
    $asdo=$_GET['asal_dojang'];
    $namap=$_GET['nama_peserta'];
    $noreg=$_GET['no_reg'];
    $tmptl=$_GET['tmptlahir'];
    $tgll=$_GET['tgllahir'];
    $date = date("Y-m-d", strtotime($tgll));
    $sabks=$_GET['sabuk_sekarang'];
    $ambil=$_GET['ambil_sabuk'];
    
    $query = mysqli_query($conn, 
    "INSERT INTO form_ukt (id_ukt, asal_dojang, nama_peserta, no_reg, tmptlahir, tgllahir, sabuk_sekarang, ambil_sabuk)
     VALUES('', '$asdo', '$namap', '$noreg', '$tmptl', '$date', '$sabks', '$ambil')");
    header('location: ../index.php?page=data-ukt ');
}

?>