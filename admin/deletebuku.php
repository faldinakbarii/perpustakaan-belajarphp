<?php 
require __DIR__ . '/../include/functions.php';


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