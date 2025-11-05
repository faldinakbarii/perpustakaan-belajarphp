<?php 
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginUser"]) || !isset($_SESSION["dataUser"])) {
    header("Location: ../auth/login.php");
    exit;
}

$tanggalSekarang = date('Y-m-d');

$id = $_GET["i"];
$nisn = $_SESSION["dataUser"]["nisn"];

if (!isset($id)) {
    header("Location: ../profile.php");
    exit;
}

mysqli_query($database, "UPDATE requests SET status = '2', tanggal_pengajuan_kembali = '$tanggalSekarang' WHERE nisn = '$nisn' AND id = '$id'");

header("Location: ../profile.php");