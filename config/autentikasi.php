<?php
session_start();
include ('koneksi.php');
$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email' AND password = '$password'");

if (mysqli_num_rows($query) == 1) {
    header ('Location: ../app/index.php?page=dashboard'); 
    $admin = mysqli_fetch_array($query);
    $_SESSION['nama_adm']=$admin['nama_adm'];
    $_SESSION['level']= $admin['level'];
    exit;
}
else if ($email=='' || $password==''){
    // Login failed, display error message
    header('Location: ../login.php?error=1'); // Add error=2 to the URL
}
else {
        // Login failed, display error message
        header('Location: ../login.php?error=2'); // Add error=1 to the URL
        exit; // Stop script execution
    }
?>
