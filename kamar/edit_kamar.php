<?php
require_once "../koneksi.php";
$id = $_GET["id"];

$resultKmr = mysqli_query($conn, "SELECT * FROM kamar WHERE id='$id'");
$resultKmr = mysqli_fetch_array($resultKmr);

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
        <h2>Edit Kamar</h2>
        <form action="proses_edit_kamar.php" method="post">
            <label for="nomor_kamar">Nomor kamar : </label>
            <input type="text" name="nomor_kamar" id="" value="<?= $resultKmr['nomor_kamar'] ?>"><br>
            <select name="tipe_kamar">
                <option value="Single" <?php if ($resultKmr['tipe_kamar'] == "Single") echo 'selected'?>>Single</option>
                <option value="Double" <?php if ($resultKmr['tipe_kamar'] == "Double") echo 'selected'?>>Double</option>
                <option value="Suite" <?php if ($resultKmr['tipe_kamar'] == "Suite") echo 'selected'?>>Suite</option>
            </select>
            <label for="harga_per_malam">Harga per Kamar : </label>
            <input type="text" name="harga_per_malam" id="" value="<?= $resultKmr['harga_per_malam'] ?>"><br>
            <label for="status">Status : </label>
            <select name="status">
                <option value="Tersedia" <?php if ($resultKmr['status'] == "Tersedia") echo 'selected'?>>Tersedia</option>
                <option value="Terisi" <?php if ($resultKmr['status'] == "Terisi") echo 'selected'?>>Terisi</option>
            </select>
            <br>
            <input type="submit" value="Simpan">
        </form>
    </div>
    </body>
    
    </html>