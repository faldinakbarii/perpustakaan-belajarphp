<?php 
session_start();
require __DIR__ . '/../include/functions.php';

$id = $_GET["i"];

if (!isset($_GET["i"])) {
    header("Location: ../profile.php");
    exit;
}

mysqli_query($database, "DELETE FROM requests WHERE id = '$id'");

header("Location: ../profile.php");