<?php
require_once "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="../style_mahasiswa.css">
</head> 

<body>
    <div class="container">
        <h2>Tambah Tamu Baru</h2>
        <form action="proses_tambah_tamu.php" method="post">
            <label for="nama">Nama Lengkap : </label>
            <input type="text" name="nama" id=""><br>
            <label for="no_ktp">No KTP : </label>
            <input type="text" name="no_ktp" id=""><br>
            <label for="no_hp">No HP : </label>
            <input type="text" name="no_hp" id=""><br>
            <label for="alamat">Alamat : </label>
            <input type="text" name="alamat" id=""><br>
            <br>
            <input type="submit" value="Simpan">
        </form>
    </div>
    </body>
    
    </html>