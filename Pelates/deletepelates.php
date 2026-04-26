<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$id = (int)$_GET['id'];
$conn->query("DELETE FROM Pelates WHERE ID_Pelati=$id");
$conn->close();
header("Location: getpelates.php?msg=Ο πελάτης διαγράφηκε.");
exit();
?>
