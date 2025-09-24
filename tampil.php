<?php
include "koneksi.php";
if (isset($_POST['search'])) {
    $search = $_POST['search'];

    $sql="SELECT gilang.nip, gilang.nama, gilang.jenkel, tigabelas.divisi, tigabelas.nama_superv FROM gilang LEFT JOIN tigabelas ON gilang.id_superv = tigabelas.id_superv WHERE gilang.nama LIKE '$search' ORDER BY gilang.nama ASC";
} else {
    $sql="SELECT gilang.nip, gilang.nama, gilang.jenkel, tigabelas.divisi, tigabelas.nama_superv FROM gilang LEFT JOIN tigabelas ON gilang.id_superv = tigabelas.id_superv ORDER BY gilang.nama ASC";
}

$query=mysqli_query($koneksi, $sql);

if(!$query){
    die ("Ada Salah Bang");
}else {
    echo "";
}
?>

<center>
<html>
<body>
    <head>
        <title>Data Pegawai</title>
        <link rel="stylesheet" href="style.css">
    </head>
<div class="tampil">
<h3> Data Pegawai </h3>
    <form method="post"action="">
    <input type="text" name="search" placeholder="Cari Berdasarkan Nama">
    <input type="submit" value="Cari">
</form>

<table border=1>
    <tr>
        <th> NIP </th>
        <th> Nama Pegawai </th>
        <th> Jenis Kelamin </th>
        <th> Divisi </th>
        <th> Supervisor </th>
    <tr>

<?php
while ($baris=mysqli_fetch_array($query))
{
    echo"
    <tr>
        <td>$baris[nip]</td>
        <td>$baris[nama]</td>
        <td>$baris[jenkel]</td>
        <td>$baris[divisi]</td>
        <td>$baris[nama_superv]</td>
    </tr>
    ";
}
?>
</table>
</div>
</body>
</html>
</center>