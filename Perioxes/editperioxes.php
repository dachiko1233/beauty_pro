<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$tk = $conn->real_escape_string($_GET['tk']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $onoma      = $conn->real_escape_string(trim($_POST['Onoma_Perioxis']));
    $dieythinsi = $conn->real_escape_string(trim($_POST['Dieythinsi']));
    $sql = "UPDATE Perioxes SET Onoma_Perioxis='$onoma', Dieythinsi='$dieythinsi' WHERE TK='$tk'";
    if ($conn->query($sql)) { header("Location: getperioxes.php?msg=Η περιοχή ενημερώθηκε!"); exit(); }
    else { $error = $conn->error; }
}
$row = $conn->query("SELECT * FROM Perioxes WHERE TK='$tk'")->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Επεξεργασία Περιοχής</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;}.form-card{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);}</style>
</head>
<body>
<nav class="navbar navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <a class="nav-link text-white" href="getperioxes.php"><i class="bi bi-arrow-left"></i> Πίσω</a>
  </div>
</nav>
<div class="container py-4" style="max-width:500px;">
  <div class="form-card p-4">
    <h4 class="fw-bold mb-4" style="color:#d4478a;"><i class="bi bi-pencil-square"></i> Επεξεργασία Περιοχής</h4>
    <p class="text-muted">ΤΚ: <strong><?php echo htmlspecialchars($tk); ?></strong></p>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Όνομα Περιοχής</label>
        <input type="text" name="Onoma_Perioxis" class="form-control" value="<?php echo htmlspecialchars($row['Onoma_Perioxis']); ?>">
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Διεύθυνση</label>
        <input type="text" name="Dieythinsi" class="form-control" value="<?php echo htmlspecialchars($row['Dieythinsi'] ?? ''); ?>">
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background:#d4478a;color:white;"><i class="bi bi-check-lg"></i> Ενημέρωση</button>
        <a href="getperioxes.php" class="btn btn-outline-secondary">Ακύρωση</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
