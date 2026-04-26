<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$id = (int)$_GET['id'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $onoma      = $conn->real_escape_string(trim($_POST['Onoma']));
    $epitheto   = $conn->real_escape_string(trim($_POST['Epitheto']));
    $eidikotita = $conn->real_escape_string(trim($_POST['Eidikotita']));
    $tilefono   = $conn->real_escape_string(trim($_POST['Tilefono']));
    $tk         = $conn->real_escape_string(trim($_POST['TK_Perioxis']));
    $sql = "UPDATE Prosopiko SET Onoma='$onoma',Epitheto='$epitheto',Eidikotita='$eidikotita',Tilefono='$tilefono',TK_Perioxis='$tk' WHERE ID_Prosopikoy=$id";
    if ($conn->query($sql)) { header("Location: getprosopiko.php?msg=Τα στοιχεία ενημερώθηκαν!"); exit(); }
    else { $error = $conn->error; }
}
$row = $conn->query("SELECT * FROM Prosopiko WHERE ID_Prosopikoy=$id")->fetch_assoc();
$perioxes = $conn->query("SELECT TK, Onoma_Perioxis FROM Perioxes ORDER BY Onoma_Perioxis");
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Επεξεργασία Υπαλλήλου</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;}.form-card{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);}</style>
</head>
<body>
<nav class="navbar navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <a class="nav-link text-white" href="getprosopiko.php"><i class="bi bi-arrow-left"></i> Πίσω</a>
  </div>
</nav>
<div class="container py-4" style="max-width:580px;">
  <div class="form-card p-4">
    <h4 class="fw-bold mb-4" style="color:#e8507a;"><i class="bi bi-pencil-square"></i> Επεξεργασία Υπαλλήλου</h4>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Όνομα</label>
          <input type="text" name="Onoma" class="form-control" value="<?php echo htmlspecialchars($row['Onoma']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Επίθετο</label>
          <input type="text" name="Epitheto" class="form-control" value="<?php echo htmlspecialchars($row['Epitheto']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Ειδικότητα</label>
          <input type="text" name="Eidikotita" class="form-control" value="<?php echo htmlspecialchars($row['Eidikotita']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Τηλέφωνο</label>
          <input type="text" name="Tilefono" class="form-control" value="<?php echo htmlspecialchars($row['Tilefono']); ?>">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Περιοχή</label>
          <select name="TK_Perioxis" class="form-select">
            <option value="">-- Επιλέξτε --</option>
            <?php if($perioxes): while($p=$perioxes->fetch_assoc()): ?>
              <option value="<?php echo $p['TK']; ?>" <?php echo $row['TK_Perioxis']==$p['TK']?'selected':''; ?>>
                <?php echo htmlspecialchars($p['Onoma_Perioxis']); ?>
              </option>
            <?php endwhile; endif; ?>
          </select>
        </div>
        <div class="col-12 d-flex gap-2">
          <button type="submit" class="btn" style="background:#e8507a;color:white;"><i class="bi bi-check-lg"></i> Ενημέρωση</button>
          <a href="getprosopiko.php" class="btn btn-outline-secondary">Ακύρωση</a>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
