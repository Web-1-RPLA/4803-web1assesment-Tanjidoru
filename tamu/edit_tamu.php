<?php
require_once "../koneksi.php";
$id = $_GET['id'];

$resultTmu = mysqli_query($conn, "SELECT * FROM tamu WHERE id='$id'");
$resultTmu = mysqli_fetch_assoc($resultTmu);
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
        <h2>Edit Data Tamu</h2>
        <form action="proses_edit_tamu.php?id=<?= $id ?>" method="post">
            <label for="nama">Nama Lengkap : </label>
            <input type="text" name="nama" id="" value="<?= $resultTmu['nama'] ?>"><br>
            <label for="no_ktp">No KTP : </label>
            <input type="text" name="no_ktp" id="" value="<?= $resultTmu['no_ktp'] ?>"><br>
            <label for="Kelas">No HP : </label>
            <input type="text" name="no_hp" id="" value="<?= $resultTmu['no_hp'] ?>"><br>
            <label for="Kelas">Alamat : </label>
            <input type="text" name="alamat" id="" value="<?= $resultTmu['alamat'] ?>"><br>
            <br>
            <input type="submit" value="Simpan">
        </form>
    </div>
</body>

</html>