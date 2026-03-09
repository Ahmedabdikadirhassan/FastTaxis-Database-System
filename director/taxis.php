<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT t.taxiID, t.taxiModel, t.licensePlate, t.nextServiceDate,
               o.officeName,
               CONCAT(ow.firstName,' ',ow.lastName) AS ownerName
        FROM Taxi t
        JOIN Office o ON o.officeID = t.officeID
        JOIN Owner ow ON ow.ownerID = t.ownerID
        ORDER BY t.taxiID";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Taxis - Director</title></head>
<body>
  <h2>All Taxis</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Model</th><th>Plate</th><th>Next Service</th><th>Office</th><th>Owner</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["taxiID"]) ?></td>
        <td><?= htmlspecialchars($row["taxiModel"]) ?></td>
        <td><?= htmlspecialchars($row["licensePlate"]) ?></td>
        <td><?= htmlspecialchars($row["nextServiceDate"]) ?></td>
        <td><?= htmlspecialchars($row["officeName"]) ?></td>
        <td><?= htmlspecialchars($row["ownerName"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>