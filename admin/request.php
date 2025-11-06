<?php 
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$id = $_GET["i"];
$status = $_GET["s"];

if (!isset($id) || !isset($status)) {
    header("Location: permintaanPeminjaman.php");
    exit;
}

$request = ShowsUseAssoc("SELECT * FROM requests WHERE id = '$id'");
$kode = $request[0]["kode"];

if (count($request) === 0) {
    header("Location: permintaanPeminjaman.php");
    exit;
}

if ($status == 1) {

    $cekBuku = ShowsUseAssoc("SELECT jumlah_buku FROM buku WHERE kode_buku = '$kode'");
    if ($cekBuku[0]['jumlah_buku'] <= 0) {
        echo "<script>alert('❌ Stok buku habis!'); window.location.href='permintaanPeminjaman.php';</script>";
        exit;
    }

    mysqli_query($database, "UPDATE requests SET status = '$status' WHERE id = '$id'");
    mysqli_query($database, "UPDATE buku SET jumlah_buku = jumlah_buku - 1, peminjam = peminjam + 1 WHERE kode_buku = '$kode'");
} else {
    mysqli_query($database, "UPDATE requests SET status = '0' WHERE id = '$id'");
}

header("Location: permintaanPeminjaman.php");
exit;
?>