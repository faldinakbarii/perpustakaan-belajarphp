<?php 
session_start();
session_destroy();
session_abort();
$_SESSION = [];
setcookie("idn", "", time() - 100000, "/");
header("Location: ../index.php");