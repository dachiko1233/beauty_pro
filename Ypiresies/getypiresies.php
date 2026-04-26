<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);
$result = $conn->query("SELECT * FROM Ypiresies ORDER BY Katigoria, Titlos");
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Υπηρεσίες</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../Pelates/getpelates.php"><i class="bi bi-people"></i> Πελάτες</a></li>
        <li class="nav-item"><a class="nav-link active" href="getypiresies.php"><i class="bi bi-scissors"></i> Υπηρεσίες</a></li>
        <li class="nav-item"><a class="nav-link" href="../Prosopiko/getprosopiko.php"><i class="bi bi-person-badge"></i> Προσωπικό</a></li>
        <li class="nav-item"><a class="nav-link" href="../Perioxes/getperioxes.php"><i class="bi bi-geo-alt"></i> Περιοχές</a></li>
        <li class="nav-item"><a class="nav-link" href="../Rantevou/getrantevou.php"><i class="bi bi-calendar-check"></i> Ραντεβού</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Έξοδος</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold" style="color:#8b2fc9;"><i class="bi bi-scissors"></i> Υπηρεσίες</h3>
    <a href="addypiresies.php" class="btn" style="background:#8b2fc9;color:white;border-radius:10px;">
      <i class="bi bi-plus-circle"></i> Νέα Υπηρεσία
    </a>
  </div>

  <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle bg-white rounded shadow-sm">
      <thead style="background:linear-gradient(135deg,#8b2fc9,#c94b8a);color:white;">
        <tr><th>#</th><th>Τίτλος</th><th>Κατηγορία</th><th>Τιμή (€)</th><th>Διάρκεια (λεπτά)</th><th>Ενέργειες</th></tr>
      </thead>
      <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['Kodikos_Ypiresies']; ?></td>
          <td><?php echo htmlspecialchars($row['Titlos']); ?></td>
          <td><span class="badge" style="background:#e8d5f5;color:#8b2fc9;"><?php echo htmlspecialchars($row['Katigoria']); ?></span></td>
          <td><?php echo number_format($row['Timi'], 2); ?></td>
          <td><?php echo $row['Diarkeia']; ?></td>
          <td>
            <a href="editypiresies.php?id=<?php echo $row['Kodikos_Ypiresies']; ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
            <a href="deleteypiresies.php?id=<?php echo $row['Kodikos_Ypiresies']; ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Διαγραφή υπηρεσίας;')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Δεν υπάρχουν υπηρεσίες.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
