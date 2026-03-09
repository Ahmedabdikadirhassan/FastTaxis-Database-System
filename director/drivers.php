<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT d.staffID AS driverID, s.firstName, s.lastName, d.status, d.licenseNumber,
               o.officeName
        FROM Driver d
        JOIN Staff s ON s.staffID = d.staffID
        JOIN Office o ON o.officeID = s.officeID
        ORDER BY d.staffID";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Drivers - Director</title></head>
<body>
  <h2>All Drivers</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>Driver ID</th><th>Name</th><th>Status</th><th>License</th><th>Office</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["driverID"]) ?></td>
        <td><?= htmlspecialchars($row["firstName"]." ".$row["lastName"]) ?></td>
        <td><?= htmlspecialchars($row["status"]) ?></td>
        <td><?= htmlspecialchars($row["licenseNumber"]) ?></td>
        <td><?= htmlspecialchars($row["officeName"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>