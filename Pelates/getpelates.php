<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM Pelates";
if ($search) $sql .= " WHERE Onoma LIKE '%$search%' OR Epitheto LIKE '%$search%' OR Tilefono LIKE '%$search%'";
$sql .= " ORDER BY Epitheto, Onoma";
$result = $conn->query($sql);
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Πελάτες</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>body{background:#fdf6fb;}</style>
</head>
<body>
<?php
// Fix navbar paths for subdirectory
$navFix = true;
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-stars"></i> Beauty Pro</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="getpelates.php"><i class="bi bi-people"></i> Πελάτες</a></li>
        <li class="nav-item"><a class="nav-link" href="../Ypiresies/getypiresies.php"><i class="bi bi-scissors"></i> Υπηρεσίες</a></li>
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
    <h3 class="fw-bold" style="color:#c94b8a;"><i class="bi bi-people-fill"></i> Πελάτες</h3>
    <a href="addpelates.php" class="btn" style="background:#c94b8a;color:white;border-radius:10px;">
      <i class="bi bi-person-plus"></i> Νέος Πελάτης
    </a>
  </div>

  <!-- Search -->
  <form method="GET" class="mb-4">
    <div class="input-group" style="max-width:400px;">
      <input type="text" name="search" class="form-control" placeholder="Αναζήτηση..." value="<?php echo htmlspecialchars($search); ?>">
      <button class="btn" type="submit" style="background:#c94b8a;color:white;"><i class="bi bi-search"></i></button>
      <?php if($search): ?><a href="getpelates.php" class="btn btn-outline-secondary">✕</a><?php endif; ?>
    </div>
  </form>

  <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle bg-white rounded shadow-sm">
      <thead style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);color:white;">
        <tr>
          <th>#</th><th>Όνομα</th><th>Επίθετο</th><th>Τηλέφωνο</th>
          <th>Ημ. Γέννησης</th><th>Σημειώσεις</th><th>Ενέργειες</th>
        </tr>
      </thead>
      <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['ID_Pelati']; ?></td>
          <td><?php echo htmlspecialchars($row['Onoma']); ?></td>
          <td><?php echo htmlspecialchars($row['Epitheto']); ?></td>
          <td><?php echo htmlspecialchars($row['Tilefono']); ?></td>
          <td><?php echo $row['Hmer_Gennisis'] ?? '-'; ?></td>
          <td><?php echo htmlspecialchars($row['Simeioseis'] ?? ''); ?></td>
          <td>
            <a href="editpelates.php?id=<?php echo $row['ID_Pelati']; ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
            <a href="deletepelates.php?id=<?php echo $row['ID_Pelati']; ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Διαγραφή πελάτη;')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Δεν βρέθηκαν πελάτες.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
