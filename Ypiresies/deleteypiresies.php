<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$id = (int)$_GET['id'];
$conn->query("DELETE FROM Ypiresies WHERE Kodikos_Ypiresies=$id");
$conn->close();
header("Location: getypiresies.php?msg=Η υπηρεσία διαγράφηκε.");
exit();
?>
