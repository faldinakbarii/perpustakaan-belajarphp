<?php 
require __DIR__ . '/database.php';

mysqli_query($database, "UPDATE buku SET peminjam = 0");



