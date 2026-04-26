<?php
session_start();
if (!isset($_SESSION["loggedin"])) { header("Location: ../login.html"); exit(); }
require_once "../dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);

$filter_date = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';
$filter_pelatis = isset($_GET['pelatis']) ? (int)$_GET['pelatis'] : 0;

$sql = "SELECT R.*, 
    P.Onoma as PelatisOnoma, P.Epitheto as PelatisEpitheto,
    Y.Titlos as YpiresiaTitle, Y.Timi,
    PR.Onoma as ProsOnoma, PR.Epitheto as ProsEpitheto
    FROM Rantevou R
    JOIN Pelates P ON R.ID_Pelati = P.ID_Pelati
    JOIN Ypiresies Y ON R.Kodikos_Ypiresies = Y.Kodikos_Ypiresies
    JOIN Prosopiko PR ON R.ID_Prosopikoy = PR.ID_Prosopikoy
    WHERE 1=1";

if ($filter_date) $sql .= " AND R.Hmerominia='$filter_date'";
if ($filter_pelatis) $sql .= " AND R.ID_Pelati=$filter_pelatis";
$sql .= " ORDER BY R.Hmerominia DESC, R.Wra";

$result = $conn->query($sql);
$pelates_list = $conn->query("SELECT ID_Pelati, Onoma, Epitheto FROM Pelates ORDER BY Epitheto");
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Beauty Pro – Ραντεβού</title>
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
        <li class="nav-item"><a class="nav-link" href="../Ypiresies/getypiresies.php"><i class="bi bi-scissors"></i> Υπηρεσίες</a></li>
        <li class="nav-item"><a class="nav-link" href="../Prosopiko/getprosopiko.php"><i class="bi bi-person-badge"></i> Προσωπικό</a></li>
        <li class="nav-item"><a class="nav-link" href="../Perioxes/getperioxes.php"><i class="bi bi-geo-alt"></i> Περιοχές</a></li>
        <li class="nav-item"><a class="nav-link active" href="getrantevou.php"><i class="bi bi-calendar-check"></i> Ραντεβού</a></li>
        <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Έξοδος</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold" style="color:#c94b8a;"><i class="bi bi-calendar-check-fill"></i> Ραντεβού</h3>
    <a href="addrantevou.php" class="btn" style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);color:white;border-radius:10px;">
      <i class="bi bi-calendar-plus"></i> Νέο Ραντεβού
    </a>
  </div>

  <!-- Filters -->
  <form method="GET" class="row g-2 mb-4 align-items-end">
    <div class="col-auto">
      <label class="form-label fw-semibold">Ημερομηνία</label>
      <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($filter_date); ?>">
    </div>
    <div class="col-auto">
      <label class="form-label fw-semibold">Πελάτης</label>
      <select name="pelatis" class="form-select">
        <option value="">-- Όλοι --</option>
        <?php if($pelates_list): while($p=$pelates_list->fetch_assoc()): ?>
          <option value="<?php echo $p['ID_Pelati']; ?>" <?php echo $filter_pelatis==$p['ID_Pelati']?'selected':''; ?>>
            <?php echo htmlspecialchars($p['Epitheto'].' '.$p['Onoma']); ?>
          </option>
        <?php endwhile; endif; ?>
      </select>
    </div>
    <div class="col-auto d-flex gap-2">
      <button type="submit" class="btn" style="background:#c94b8a;color:white;"><i class="bi bi-funnel"></i> Φίλτρο</button>
      <a href="getrantevou.php" class="btn btn-outline-secondary">Καθαρισμός</a>
    </div>
  </form>

  <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-hover align-middle bg-white rounded shadow-sm">
      <thead style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);color:white;">
        <tr>
          <th>#</th><th>Ημερομηνία</th><th>Ώρα</th>
          <th>Πελάτης</th><th>Υπηρεσία</th><th>Τιμή</th><th>Αισθητικός</th><th>Ενέργειες</th>
        </tr>
      </thead>
      <tbody>
      <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['Kodikos_Rantevou']; ?></td>
          <td><?php echo $row['Hmerominia']; ?></td>
          <td><span class="badge" style="background:#c94b8a;"><?php echo $row['Wra']; ?></span></td>
          <td><?php echo htmlspecialchars($row['PelatisOnoma'].' '.$row['PelatisEpitheto']); ?></td>
          <td><?php echo htmlspecialchars($row['YpiresiaTitle']); ?></td>
          <td><?php echo number_format($row['Timi'],2); ?>€</td>
          <td><?php echo htmlspecialchars($row['ProsOnoma'].' '.$row['ProsEpitheto']); ?></td>
          <td>
            <a href="editrantevou.php?id=<?php echo $row['Kodikos_Rantevou']; ?>" class="btn btn-sm btn-outline-secondary me-1"><i class="bi bi-pencil"></i></a>
            <a href="deleterantevou.php?id=<?php echo $row['Kodikos_Rantevou']; ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Διαγραφή ραντεβού;')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted py-4">Δεν βρέθηκαν ραντεβού.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
