<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$id = (int)$_GET['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titlos    = $conn->real_escape_string(trim($_POST['Titlos']));
    $katigoria = $conn->real_escape_string(trim($_POST['Katigoria']));
    $timi      = (float)$_POST['Timi'];
    $diarkeia  = (int)$_POST['Diarkeia'];
    $sql = "UPDATE Ypiresies SET Titlos='$titlos', Katigoria='$katigoria', Timi=$timi, Diarkeia=$diarkeia WHERE Kodikos_Ypiresies=$id";
    if ($conn->query($sql)) { header("Location: getypiresies.php?msg=Η υπηρεσία ενημερώθηκε!"); exit(); }
    else { $error = $conn->error; }
}

$row = $conn->query("SELECT * FROM Ypiresies WHERE Kodikos_Ypiresies=$id")->fetch_assoc();
$conn->close();
$categories = ['Περιποίηση Άκρων','Θεραπείες Προσώπου','Αποτρίχωση','Lash/Brow Lift','Άλλο'];
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Επεξεργασία Υπηρεσίας</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;}.form-card{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);}</style>
</head>
<body>
<nav class="navbar navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <a class="nav-link text-white" href="getypiresies.php"><i class="bi bi-arrow-left"></i> Πίσω</a>
  </div>
</nav>
<div class="container py-4" style="max-width:540px;">
  <div class="form-card p-4">
    <h4 class="fw-bold mb-4" style="color:#8b2fc9;"><i class="bi bi-pencil-square"></i> Επεξεργασία Υπηρεσίας</h4>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Τίτλος *</label>
        <input type="text" name="Titlos" class="form-control" value="<?php echo htmlspecialchars($row['Titlos']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Κατηγορία</label>
        <select name="Katigoria" class="form-select">
          <?php foreach($categories as $c): ?>
            <option <?php echo $row['Katigoria']==$c?'selected':''; ?>><?php echo $c; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="form-label fw-semibold">Τιμή (€)</label>
          <input type="number" name="Timi" class="form-control" step="0.50" value="<?php echo $row['Timi']; ?>">
        </div>
        <div class="col-6">
          <label class="form-label fw-semibold">Διάρκεια (λεπτά)</label>
          <input type="number" name="Diarkeia" class="form-control" step="5" value="<?php echo $row['Diarkeia']; ?>">
        </div>
      </div>
      <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background:#8b2fc9;color:white;"><i class="bi bi-check-lg"></i> Ενημέρωση</button>
        <a href="getypiresies.php" class="btn btn-outline-secondary">Ακύρωση</a>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
