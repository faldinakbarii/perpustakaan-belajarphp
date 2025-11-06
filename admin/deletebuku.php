<?php 
session_start();
require __DIR__ . '/../include/functions.php';


if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$id = $_GET["i"];

if (!isset($id)) {
    header("Location: data_buku.php");
    exit;
}

$delete = deleteBuku($id);

if ($delete > 0) {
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