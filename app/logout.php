<?php
session_start();
unset($_SESSION['nama_adm']);
unset($_SESSION['level']);
header('Location: ../');
?>