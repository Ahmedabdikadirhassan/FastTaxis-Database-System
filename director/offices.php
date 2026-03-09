<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT officeID, officeName, location, address, phoneNumber
        FROM Office
        ORDER BY officeID";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Offices - Director</title>
</head>
<body>
  <h2>All Offices</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Name</th><th>Location</th><th>Address</th><th>Phone</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["officeID"]) ?></td>
        <td><?= htmlspecialchars($row["officeName"]) ?></td>
        <td><?= htmlspecialchars($row["location"]) ?></td>
        <td><?= htmlspecialchars($row["address"]) ?></td>
        <td><?= htmlspecialchars($row["phoneNumber"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>