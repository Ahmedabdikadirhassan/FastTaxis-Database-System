<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT s.staffID, s.firstName, s.lastName, s.gender, s.phoneNumber,
               o.officeName
        FROM Staff s
        JOIN Office o ON o.officeID = s.officeID
        ORDER BY s.staffID";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Staff - Director</title></head>
<body>
  <h2>All Staff</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Name</th><th>Gender</th><th>Phone</th><th>Office</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row["staffID"]) ?></td>
        <td><?= htmlspecialchars($row["firstName"]." ".$row["lastName"]) ?></td>
        <td><?= htmlspecialchars($row["gender"]) ?></td>
        <td><?= htmlspecialchars($row["phoneNumber"]) ?></td>
        <td><?= htmlspecialchars($row["officeName"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>