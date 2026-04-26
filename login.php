<?php
session_start();
require_once "dbinfo.php";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST["username"];
$pass = $_POST["password"];

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM Users WHERE username=? AND password=?");
$stmt->bind_param("ss", $user, $pass);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION["loggedin"] = true;
    $_SESSION["username"] = $user;
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: login.html?error=1");
    exit();
}

$conn->close();
?>
