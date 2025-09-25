<?php
include('../../config/koneksi.php');

// Check which data is being deleted and set the redirect page accordingly
if (isset($_GET['id_sabeum'])) {
    $id = $_GET['id_sabeum'];
    $query = mysqli_query($conn, "DELETE FROM sabeum WHERE id_sabeum='$id'");
    $page = 'data-sabeum';
} elseif (isset($_GET['id_dojang'])) {
    $id = $_GET['id_dojang'];
    $query = mysqli_query($conn, "DELETE FROM dojang WHERE id_dojang='$id'");
    $page = 'data-dojang';
} elseif (isset($_GET['id_jeja'])) {
    $id = $_GET['id_jeja'];
    $query = mysqli_query($conn, "DELETE FROM jeja WHERE id_jeja='$id'");
    $page = 'data-jeja';
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($conn, "DELETE FROM prestasi WHERE id='$id'");
    $page = 'data-prestasi';
} elseif (isset($_GET['id_ukt'])) {
    $idukt = $_GET['id_ukt'];
    $queryukt = mysqli_query($conn, "DELETE FROM form_ukt WHERE id_ukt='$idukt'");
    $page = 'data-ukt';
} else {
    header('location: ../index.php');
    exit;
}


header("location: ../index.php?page=$page"); 
?>