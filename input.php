<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Input Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
  <center>
    <div class="login-box">
    <h3> Tambah Pegawai </h3>
    <br>
<form action="" method="post">
<table>
    <tr>
        <td> NIP </td>
        <td> : </td>
        <td> <input type="text" name="nip"> </td>
    </tr>
    <tr>
        <td> Nama Pegawai </td>
        <td> : </td>
        <td> <input type="text" name="nama"> </td>
    </tr>
    <tr>
        <td>Jenis kelamin</td>
        <td> :</td>
        <td><select name="jenkel" id="jenkel">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select></td>
    </tr>
    <tr>
        <td> Alamat </td>
        <td> : </td>
        <td> <textarea type="text" name="alamat"></textarea> </td>
    </tr>
    <tr>
        <td>Divisi</td>
        <td>:</td>
        <td><select name="id_superv" id="id_superv">
            <?php
            include "koneksi.php";
            $query=mysqli_query($koneksi, "select * from tigabelas");
            while ($data=mysqli_fetch_array($query))
                {
            ?>
                <option value="<?php echo $data['id_superv']?>"><?php echo $data['id_superv']?></option>
            <?php 
                }
            ?>
            </select></td>
    </tr>
</table>
<br>
<button type="submit" name="proses">Simpan</button>
</form>
    </div>

<?php
include "koneksi.php";
if(isset($_POST['proses'])){
    $nip=$_POST['nip'];
    $nama=$_POST['nama'];
    $jenkel=$_POST['jenkel'];
    $alamat=$_POST['alamat'];
    $id_superv=$_POST['id_superv'];
    
    mysqli_query($koneksi, "INSERT INTO gilang (nip, nama, jenkel, alamat, id_superv) VALUES ('$nip','$nama','$jenkel','$alamat','$id_superv')");
    echo '<script>alert("Data berhasil tersimpan!");</script>'; 
}
?>
</center>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>
