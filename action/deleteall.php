<?php 
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginUser"]) || !isset($_SESSION["dataUser"])) {
    header("Location: ../auth/login.php");
    exit;
}

$nisn = $_SESSION["dataUser"]["nisn"];


mysqli_query($database, "DELETE FROM requests WHERE status = '0' AND nisn = '$nisn'");
header("Location: ../profile.php");

?>