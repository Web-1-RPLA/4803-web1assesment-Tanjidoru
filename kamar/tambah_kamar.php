<?php
require_once "../koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM kamar ORDER BY nomor_kamar");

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
        <h2>Tambah Kamar Baru</h2>
        <form action="proses_tambah_kamar.php" method="post">
            <label for="nomor_kamar">Nomor kamar : </label>
            <input type="text" name="nomor_kamar" id=""><br>
            <select name="tipe_kamar">
                <option value="Single">Single</option>
                <option value="Double">Double</option>
                <option value="Suite">Suite</option>
            </select>
            <label for="harga_per_malam">Harga per Kamar : </label>
            <input type="text" name="harga_per_malam" id=""><br>
            <label for="status">Status : </label>
            <select name="status">
                <option value="Tersedia">Tersedia</option>
                <option value="Terisi">Terisi</option>
            </select>
            <br>
            <input type="submit" value="Simpan">
        </form>
    </div>
    </body>
    
    </html>