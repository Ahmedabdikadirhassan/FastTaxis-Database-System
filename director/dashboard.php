<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");

require_once __DIR__ . "/../config/db.php";

function getCount(mysqli $mysqli, string $sql): int {
    $res = $mysqli->query($sql);
    if (!$res) return 0;
    $row = $res->fetch_row();
    return $row ? (int)$row[0] : 0;
}

$totalOffices = getCount($mysqli, "SELECT COUNT(*) FROM Office");
$totalStaff   = getCount($mysqli, "SELECT COUNT(*) FROM Staff");
$totalDrivers = getCount($mysqli, "SELECT COUNT(*) FROM Driver");
$totalTaxis   = getCount($mysqli, "SELECT COUNT(*) FROM Taxi");
$totalClients = getCount($mysqli, "SELECT COUNT(*) FROM Client");
$totalJobs    = getCount($mysqli, "SELECT COUNT(*) FROM Job");
?>
<!doctype html>
<html>
<head>
<link rel="stylesheet" href="/fasttaxis_app/assets/style.css">
<script src="/fasttaxis_app/assets/script.js" defer></script>
  <meta charset="utf-8">
  <title>Director Dashboard - FastTaxis</title>
  <style>
    body{font-family:Arial;background:#f5f7fb;margin:0;padding:28px}
    .top{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .btn{display:inline-block;padding:12px 18px;border-radius:12px;background:#111;color:#fff;text-decoration:none;margin-left:10px}
    .btn:hover{opacity:.9}

    .grid{display:grid;grid-template-columns:repeat(6, minmax(160px, 1fr));gap:16px;margin-top:18px}
    @media(max-width:1200px){ .grid{grid-template-columns:repeat(3, minmax(160px, 1fr));} }
    @media(max-width:720px){ .grid{grid-template-columns:repeat(2, minmax(160px, 1fr));} }

    /* Make the WHOLE card clickable without changing design */
    .cardLink{display:block;text-decoration:none;color:inherit}
    .card{
      background:#fff;border:1px solid #ddd;border-radius:14px;
      padding:18px;min-height:92px;
      box-shadow:0 1px 0 rgba(0,0,0,.03);
      transition:transform .12s ease, box-shadow .12s ease, border-color .12s ease;
    }
    .card:hover{
      transform:translateY(-2px);
      border-color:#cfcfcf;
      box-shadow:0 6px 16px rgba(0,0,0,.08);
    }
    .title{font-size:18px;margin-bottom:10px}
    .value{font-size:42px;font-weight:800;line-height:1}
    .hint{margin-top:18px;color:#333}
  </style>
</head>
<body>
<img src="/fasttaxis_app/assets/logo.png" alt="FastTaxis Logo" width="200" height="150">
  <div class="top">
    <h1 style="margin:0;">FastTaxis Director Dashboard</h1>
    <div>
      <a class="btn" href="reports.php">Reports</a>
      <a class="btn" href="manage_users.php">Manage Users</a>
      <a class="btn" href="view_all_jobs.php">View Jobs</a>
      <a class="btn" href="../public/logout.php">Logout</a>
    </div>
  </div>

  <!-- CLICKABLE KPI CARDS (no extra boxes below) -->
  <div class="grid">

    <a class="cardLink" href="offices.php">
      <div class="card">
        <div class="title">Offices</div>
        <div class="value"><?php echo $totalOffices; ?></div>
      </div>
    </a>

    <a class="cardLink" href="staff.php">
      <div class="card">
        <div class="title">Staff</div>
        <div class="value"><?php echo $totalStaff; ?></div>
      </div>
    </a>

    <a class="cardLink" href="drivers.php">
      <div class="card">
        <div class="title">Drivers</div>
        <div class="value"><?php echo $totalDrivers; ?></div>
      </div>
    </a>

    <a class="cardLink" href="taxis.php">
      <div class="card">
        <div class="title">Taxis</div>
        <div class="value"><?php echo $totalTaxis; ?></div>
      </div>
    </a>

    <a class="cardLink" href="clients.php">
      <div class="card">
        <div class="title">Clients</div>
        <div class="value"><?php echo $totalClients; ?></div>
      </div>
    </a>

    <a class="cardLink" href="jobs.php">
      <div class="card">
        <div class="title">Jobs</div>
        <div class="value"><?php echo $totalJobs; ?></div>
      </div>
    </a>

  </div>

  <p class="hint">Click any box above to view full records.</p>

</body>
</html>