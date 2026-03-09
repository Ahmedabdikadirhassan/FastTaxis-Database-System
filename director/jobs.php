<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT j.jobID, j.status, j.pickupDateTime, j.dropoffDateTime,
               j.pickupAddress, j.dropoffAddress, j.mileageUsed, j.charge,
               j.taxiID, j.driverID, j.clientID
        FROM Job j
        ORDER BY j.jobID DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Jobs - Director</title></head>
<body>
  <h2>All Jobs</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>JobID</th><th>Status</th><th>Pickup</th><th>Dropoff</th>
      <th>Taxi</th><th>Driver</th><th>Client</th><th>KM</th><th>Charge</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["jobID"]) ?></td>
        <td><?= htmlspecialchars($row["status"]) ?></td>
        <td><?= htmlspecialchars($row["pickupDateTime"]) ?></td>
        <td><?= htmlspecialchars($row["dropoffDateTime"]) ?></td>
        <td><?= htmlspecialchars($row["taxiID"]) ?></td>
        <td><?= htmlspecialchars($row["driverID"]) ?></td>
        <td><?= htmlspecialchars($row["clientID"]) ?></td>
        <td><?= htmlspecialchars($row["mileageUsed"]) ?></td>
        <td><?= htmlspecialchars($row["charge"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>