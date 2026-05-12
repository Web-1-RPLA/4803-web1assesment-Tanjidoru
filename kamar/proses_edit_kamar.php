<?php
require_once "../koneksi.php";

$id = mysqli_real_escape_string($conn, trim($_GET['id']));
$nomor_kamar = mysqli_real_escape_string($conn, trim($_POST['nomor_kamar']));
$tipe_kamar = mysqli_real_escape_string($conn, trim($_POST['tipe_kamar']));
$harga_per_malam = mysqli_real_escape_string($conn, trim($_POST['harga_per_malam']));
$status = mysqli_real_escape_string($conn, trim($_POST['status']));

function ifEmpty($data, $input) 
{
    if (empty($input)) {
        echo $data . " is required";
        exit();
    }
}

ifEmpty("nomor_kamar", $nomor_kamar);
ifEmpty("tipe_kamar", $tipe_kamar);
ifEmpty("harga_per_malam", $harga_per_malam);
ifEmpty("status", $status);


$sql = "UPDATE kamar SET nomor_kamar='$nomor_kamar', tipe_kama='$tipe_kamar', harga_per_malam='$harga_per_malam', status='$status '";
if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
}
