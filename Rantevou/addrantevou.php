<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once "../dbinfo.php";
    $conn = new mysqli($servername, $username, $password, $dbname);
    $id_pelati    = (int)$_POST['ID_Pelati'];
    $kod_ypiresies= (int)$_POST['Kodikos_Ypiresies'];
    $id_prosopiko = (int)$_POST['ID_Prosopikoy'];
    $hmerominia   = $conn->real_escape_string($_POST['Hmerominia']);
    $wra          = $conn->real_escape_string($_POST['Wra']);

    $sql = "INSERT INTO Rantevou (ID_Pelati, Kodikos_Ypiresies, ID_Prosopikoy, Hmerominia, Wra)
            VALUES ($id_pelati, $kod_ypiresies, $id_prosopiko, '$hmerominia', '$wra')";
    if ($conn->query($sql)) {
        header("Location: getrantevou.php?msg=Το ραντεβού καταχωρήθηκε επιτυχώς!");
        exit();
    } else {
        $error = $conn->error;
    }
    $conn->close();
}

require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$pelates   = $conn->query("SELECT ID_Pelati, Onoma, Epitheto FROM Pelates ORDER BY Epitheto, Onoma");
$ypiresies = $conn->query("SELECT Kodikos_Ypiresies, Titlos, Katigoria, Timi FROM Ypiresies ORDER BY Katigoria, Titlos");
$prosopiko = $conn->query("SELECT ID_Prosopikoy, Onoma, Epitheto, Eidikotita FROM Prosopiko ORDER BY Epitheto, Onoma");
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Νέο Ραντεβού</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body{background:#fdf6fb;}
    .form-card{background:white;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,0.08);}
    .form-control:focus,.form-select:focus{border-color:#c94b8a;box-shadow:0 0 0 0.2rem rgba(201,75,138,0.15);}
  </style>
</head>
<body>
<nav class="navbar navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <a class="nav-link text-white" href="getrantevou.php"><i class="bi bi-arrow-left"></i> Πίσω</a>
  </div>
</nav>
<div class="container py-4" style="max-width:640px;">
  <div class="form-card p-4">
    <h4 class="fw-bold mb-4" style="color:#c94b8a;"><i class="bi bi-calendar-plus"></i> Νέο Ραντεβού</h4>
    <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
      <div class="row g-3">
        <!-- Pelatis -->
        <div class="col-12">
          <label class="form-label fw-semibold"><i class="bi bi-person"></i> Πελάτης *</label>
          <select name="ID_Pelati" class="form-select" required>
            <option value="">-- Επιλέξτε Πελάτη --</option>
            <?php if($pelates): while($p=$pelates->fetch_assoc()): ?>
              <option value="<?php echo $p['ID_Pelati']; ?>">
                <?php echo htmlspecialchars($p['Epitheto'].' '.$p['Onoma']); ?>
              </option>
            <?php endwhile; endif; ?>
          </select>
        </div>

        <!-- Ypiresia -->
        <div class="col-12">
          <label class="form-label fw-semibold"><i class="bi bi-scissors"></i> Υπηρεσία *</label>
          <select name="Kodikos_Ypiresies" class="form-select" required>
            <option value="">-- Επιλέξτε Υπηρεσία --</option>
            <?php if($ypiresies): while($y=$ypiresies->fetch_assoc()): ?>
              <option value="<?php echo $y['Kodikos_Ypiresies']; ?>">
                <?php echo htmlspecialchars($y['Katigoria'].' → '.$y['Titlos'].' ('.$y['Timi'].'€)'); ?>
              </option>
            <?php endwhile; endif; ?>
          </select>
        </div>

        <!-- Prosopiko -->
        <div class="col-12">
          <label class="form-label fw-semibold"><i class="bi bi-person-badge"></i> Αισθητικός *</label>
          <select name="ID_Prosopikoy" class="form-select" required>
            <option value="">-- Επιλέξτε Αισθητικό --</option>
            <?php if($prosopiko): while($pr=$prosopiko->fetch_assoc()): ?>
              <option value="<?php echo $pr['ID_Prosopikoy']; ?>">
                <?php echo htmlspecialchars($pr['Epitheto'].' '.$pr['Onoma'].' ('.$pr['Eidikotita'].')'); ?>
              </option>
            <?php endwhile; endif; ?>
          </select>
        </div>

        <!-- Imerominia & Wra -->
        <div class="col-md-6">
          <label class="form-label fw-semibold"><i class="bi bi-calendar"></i> Ημερομηνία *</label>
          <input type="date" name="Hmerominia" class="form-control"
                 value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold"><i class="bi bi-clock"></i> Ώρα *</label>
          <input type="time" name="Wra" class="form-control" min="09:00" max="20:00" required>
        </div>

        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);color:white;">
            <i class="bi bi-check-lg"></i> Καταχώρηση Ραντεβού
          </button>
          <a href="getrantevou.php" class="btn btn-outline-secondary">Ακύρωση</a>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
