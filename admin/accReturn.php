<?php
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

if (!isset($_GET["i"]) || !isset($_GET["s"])) {
    header("Location: prosesKembaliBuku.php");
    exit;
}

$id = $_GET["i"];
$status = $_GET["s"];

$request = ShowsUseAssoc("SELECT * FROM requests WHERE id = '$id'");
$nisn = ShowsUseAssoc("SELECT nisn FROM requests WHERE id = '$id'")[0]["nisn"];

if (count($request) > 0) {
    $kode = $request[0]["kode"];

    mysqli_query($database, "UPDATE requests SET status = '$status' WHERE id = '$id'");

    if ($status == '3') {
        mysqli_query($database, "
            UPDATE buku 
            SET 
            jumlah_buku = jumlah_buku + 1, 
            peminjam = peminjam - 1 
            WHERE kode_buku = '$kode'
        ");

        mysqli_query($database, "UPDATE member SET pengembalian = pengembalian + 1 WHERE nisn = '$nisn'");
        mysqli_query($database, "DELETE FROM requests WHERE status = '3' AND id = '$id'");
    }
}

header("Location: prosesKembaliBuku.php");
exit;