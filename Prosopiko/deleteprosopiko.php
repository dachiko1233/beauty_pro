<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$id = (int)$_GET['id'];
$conn->query("DELETE FROM Prosopiko WHERE ID_Prosopikoy=$id");
$conn->close();
header("Location: getprosopiko.php?msg=Ο υπάλληλος διαγράφηκε.");
exit();
?>
