<?php 
$database = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$database) {
    echo "Tidak terkoneksi dengan database" . mysqli_errno($database);
}