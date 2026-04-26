<?php
session_start();
if (!isset($_SESSION["loggedin"])) {
  header("Location: login.html");
  exit();
}
require_once "dbinfo.php";
$conn = new mysqli($servername, $username, $password, $dbname);

// Count stats
$pelates = $conn->query("SELECT COUNT(*) as c FROM Pelates")->fetch_assoc()['c'];
$prosopiko = $conn->query("SELECT COUNT(*) as c FROM Prosopiko")->fetch_assoc()['c'];
$ypiresies = $conn->query("SELECT COUNT(*) as c FROM Ypiresies")->fetch_assoc()['c'];
$rantevou = $conn->query("SELECT COUNT(*) as c FROM Rantevou")->fetch_assoc()['c'];

// Today's appointments
$today = date('Y-m-d');
$todayR = $conn->query("SELECT R.*, P.Onoma, P.Epitheto, Y.Titlos, PR.Onoma as PrOnoma, PR.Epitheto as PrEpitheto
    FROM Rantevou R
    JOIN Pelates P ON R.ID_Pelati = P.ID_Pelati
    JOIN Ypiresies Y ON R.Kodikos_Ypiresies = Y.Kodikos_Ypiresies
    JOIN Prosopiko PR ON R.ID_Prosopikoy = PR.ID_Prosopikoy
    WHERE R.Hmerominia = '$today'
    ORDER BY R.Wra");
$conn->close();
?>
<!DOCTYPE html>
<html lang="el">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beauty Pro – Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #fdf6fb;
    }

    .stat-card {
      border-radius: 16px;
      border: none;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-4px);
    }

    .stat-icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      color: white;
    }

    .card-title {
      font-size: 2rem;
      font-weight: 700;
    }

    .section-title {
      color: #c94b8a;
      font-weight: 700;
      border-bottom: 2px solid #f0b8d8;
      padding-bottom: 0.5rem;
    }
  </style>
</head>

<body>
  <?php include 'navbar.php'; ?>

  <div class="container py-5">
    <!-- Welcome -->
    <div class="mb-4">
      <h2 class="fw-bold" style="color:#8b2fc9;">
        <i class="bi bi-hand-wave"></i> Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION["username"]); ?>!
      </h2>
      <p class="text-muted"><?php echo date('l, d F Y'); ?> &nbsp;|&nbsp; Ινστιτούτο Αισθητικής Beauty Pro</p>
    </div>

    <!-- Stats -->
    <div class="row g-4 mb-5">
      <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#c94b8a,#e07bb0)"><i
                class="bi bi-people-fill"></i></div>
            <div>
              <div class="card-title text-dark"><?php echo $pelates; ?></div>
              <div class="text-muted small">Πελάτες</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#8b2fc9,#b06de0)"><i
                class="bi bi-scissors"></i></div>
            <div>
              <div class="card-title text-dark"><?php echo $ypiresies; ?></div>
              <div class="text-muted small">Υπηρεσίες</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#e8507a,#f08090)"><i
                class="bi bi-person-badge-fill"></i></div>
            <div>
              <div class="card-title text-dark"><?php echo $prosopiko; ?></div>
              <div class="text-muted small">Προσωπικό</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
          <div class="d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:linear-gradient(135deg,#d4478a,#8b2fc9)"><i
                class="bi bi-calendar-check-fill"></i></div>
            <div>
              <div class="card-title text-dark"><?php echo $rantevou; ?></div>
              <div class="text-muted small">Ραντεβού</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Today's appointments -->
    <h5 class="section-title mb-3"><i class="bi bi-calendar-day"></i> Ραντεβού Σήμερα</h5>
    <?php if ($todayR && $todayR->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle bg-white rounded shadow-sm">
          <thead style="background:linear-gradient(135deg,#c94b8a,#8b2fc9);color:white;">
            <tr>
              <th>Ώρα</th>
              <th>Πελάτης</th>
              <th>Υπηρεσία</th>
              <th>Αισθητικός</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($r = $todayR->fetch_assoc()): ?>
              <tr>
                <td><span class="badge" style="background:#c94b8a;"><?php echo $r['Wra']; ?></span></td>
                <td><?php echo htmlspecialchars($r['Onoma'] . ' ' . $r['Epitheto']); ?></td>
                <td><?php echo htmlspecialchars($r['Titlos']); ?></td>
                <td><?php echo htmlspecialchars($r['PrOnoma'] . ' ' . $r['PrEpitheto']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert" style="background:#fce4f3;border:1px solid #f0b8d8;color:#8b2fc9;">
        <i class="bi bi-info-circle"></i> Δεν υπάρχουν ραντεβού για σήμερα.
      </div>
    <?php endif; ?>

    <!-- Quick links -->
    <h5 class="section-title mt-5 mb-3"><i class="bi bi-lightning-fill"></i> Γρήγορες Ενέργειες</h5>
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <a href="Rantevou/addrantevou.php" class="btn w-100 py-3"
          style="background:#c94b8a;color:white;border-radius:12px;">
          <i class="bi bi-calendar-plus fs-4 d-block mb-1"></i> Νέο Ραντεβού
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="Pelates/addpelates.php" class="btn w-100 py-3"
          style="background:#8b2fc9;color:white;border-radius:12px;">
          <i class="bi bi-person-plus fs-4 d-block mb-1"></i> Νέος Πελάτης
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="Ypiresies/addypiresies.php" class="btn w-100 py-3"
          style="background:#e8507a;color:white;border-radius:12px;">
          <i class="bi bi-plus-circle fs-4 d-block mb-1"></i> Νέα Υπηρεσία
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="Prosopiko/addprosopiko.php" class="btn w-100 py-3"
          style="background:#d4478a;color:white;border-radius:12px;">
          <i class="bi bi-person-badge fs-4 d-block mb-1"></i> Νέος Υπάλληλος
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>