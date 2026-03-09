<?php
require_once __DIR__ . "/../config/auth.php";
requireRole("DIRECTOR");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT c.clientID, c.phoneNumber, c.email, c.address,
               pc.firstName AS pFirst, pc.lastName AS pLast,
               bc.companyName
        FROM Client c
        LEFT JOIN PrivateClient pc ON pc.clientID = c.clientID
        LEFT JOIN BusinessClient bc ON bc.clientID = c.clientID
        ORDER BY c.clientID";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Clients - Director</title></head>
<body>
  <h2>All Clients</h2>
  <p><a href="dashboard.php">← Back to Dashboard</a></p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th><th>Type</th><th>Name/Company</th><th>Phone</th><th>Email</th><th>Address</th>
    </tr>
    <?php while($row = $res->fetch_assoc()): ?>
      <?php
        $type = $row["companyName"] ? "Business" : "Private";
        $name = $row["companyName"]
          ? $row["companyName"]
          : trim(($row["pFirst"] ?? "")." ".($row["pLast"] ?? ""));
      ?>
      <tr>
        <td><?= htmlspecialchars($row["clientID"]) ?></td>
        <td><?= htmlspecialchars($type) ?></td>
        <td><?= htmlspecialchars($name) ?></td>
        <td><?= htmlspecialchars($row["phoneNumber"]) ?></td>
        <td><?= htmlspecialchars($row["email"]) ?></td>
        <td><?= htmlspecialchars($row["address"]) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>