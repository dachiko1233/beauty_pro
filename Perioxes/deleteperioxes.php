<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$tk = $conn->real_escape_string($_GET['tk']);
$conn->query("DELETE FROM Perioxes WHERE TK='$tk'");
$conn->close();
header("Location: getperioxes.php?msg=Η περιοχή διαγράφηκε.");
exit();
?>
