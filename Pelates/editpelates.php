<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);

$id = (int)$_GET['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $onoma    = $conn->real_escape_string(trim($_POST['Onoma']));
    $epitheto = $conn->real_escape_string(trim($_POST['Epitheto']));
    $tilefono = $conn->real_escape_string(trim($_POST['Tilefono']));
    $hmer     = $conn->real_escape_string($_POST['Hmer_Gennisis']);
    $simeio   = $conn->real_escape_string(trim($_POST['Simeioseis']));

    $sql = "UPDATE Pelates SET Onoma='$onoma', Epitheto='$epitheto', Tilefono='$tilefono',
            Hmer_Gennisis='$hmer', Simeioseis='$simeio' WHERE ID_Pelati=$id";
    if ($conn->query($sql)) {
        header("Location: getpelates.php?msg=Τα στοιχεία ενημερώθηκαν!");
        exit();
    } else {
        $error = "Σφάλμα: " . $conn->error;
    }
}

$row = $conn->query("SELECT * FROM Pelates WHERE ID_Pelati=$id")->fetch_assoc();
$conn->close();
if (!$row) { header("Location: getpelates.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Επεξεργασία Πελάτη</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;} .form-card{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="getpelates.php"><i class="bi bi-arrow-left"></i> Πίσω</a>
    </div>
  </div>
</nav>
<div class="container py-4" style="max-width:600px;">
  <div class="form-card p-4">
    <h4 class="fw-bold mb-4" style="color:#c94b8a;"><i class="bi bi-pencil-square"></i> Επεξεργασία Πελάτη</h4>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Όνομα *</label>
          <input type="text" name="Onoma" class="form-control" value="<?php echo htmlspecialchars($row['Onoma']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Επίθετο *</label>
          <input type="text" name="Epitheto" class="form-control" value="<?php echo htmlspecialchars($row['Epitheto']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Τηλέφωνο</label>
          <input type="text" name="Tilefono" class="form-control" value="<?php echo htmlspecialchars($row['Tilefono']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Ημερομηνία Γέννησης</label>
          <input type="date" name="Hmer_Gennisis" class="form-control" value="<?php echo $row['Hmer_Gennisis']; ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Σημειώσεις</label>
          <textarea name="Simeioseis" class="form-control" rows="3"><?php echo htmlspecialchars($row['Simeioseis'] ?? ''); ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn" style="background:#c94b8a;color:white;"><i class="bi bi-check-lg"></i> Ενημέρωση</button>
          <a href="getpelates.php" class="btn btn-outline-secondary">Ακύρωση</a>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
