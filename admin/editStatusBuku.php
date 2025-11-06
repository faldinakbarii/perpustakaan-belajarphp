<?php 
session_start();
require __DIR__ . '/../config/database.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$id = $_GET["i"];
$status = $_GET["s"];

if (!isset($id) || !isset($status)) {
    header("Location: data_buku.php");
    exit;
}

mysqli_query($database, "UPDATE buku SET visibility = '$status' WHERE id = '$id'");

if (mysqli_affected_rows($database) > 0) {
    echo "
    <script>
    document.location.href = 'data_buku.php';
    </script>
    ";
} else {
    echo "
    <script>
    document.location.href = 'data_buku.php';
    </script>
    ";
}