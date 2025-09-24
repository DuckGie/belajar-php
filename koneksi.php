<?php 
$server     ="localhost";
$user       ="root";
$password   ="";
$db         ="pts";

$koneksi = mysqli_connect($server,$user,$password,$db);
if (!$koneksi) {
    die("<script>alert('Gagal tersambung dengan database.')</script>");
}else {
    echo " ";
}
?>