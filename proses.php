<?php
session_start();

$_SESSION["nama"] = $_POST["nama"];
$_SESSION["umur"] = $_POST["umur"];
$_SESSION["alamat"] = $_POST["alamat"];
$_SESSION["hobi"] = $_POST["hobi"];

header("Location: papar.php");
exit();
?>