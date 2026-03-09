<?php
// public/login.php
session_start();
if (isset($_SESSION["user"])) {
    // already logged in, go to correct dashboard
    $role = $_SESSION["user"]["role"];
    if ($role === "DIRECTOR") header("Location: /fasttaxis_app/director/dashboard.php");
    if ($role === "STAFF")    header("Location: /fasttaxis_app/staff/dashboard.php");
    if ($role === "DRIVER")   header("Location: /fasttaxis_app/driver/dashboard.php");
    if ($role === "OWNER")    header("Location: /fasttaxis_app/owner/dashboard.php");
    exit;
}


$error = isset($_GET["error"]);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>FastTaxis Login</title>
  <link rel="stylesheet" href="/fasttaxis_app/assets/style.css">
</head>
<body>

  <div class="container">
    <div class="center-box card">
      <div class="brand" style="justify-content:center; margin-bottom:10px;">
        <img src="/fasttaxis_app/assets/login_log.png" alt="FastTaxis Logo">
      </div>

      <h1 style="margin:0 0 10px 0; text-align:center;">FastTaxis <span style="color:#ffde59;">System</span> Login</h1>

      <?php if ($error): ?>
        <div class="alert">Invalid login</div>
      <?php endif; ?>

      <form class="form" method="post" action="/fasttaxis_app/public/login_process.php">
        <div>
          <label><b>Username</b></label>
          <input class="input" name="username" required>
        </div>
        <div>
          <label><b>Password</b></label>
          <input class="input" type="password" name="password" required>
        </div>
        <button class="btn" type="submit">Login</button>
        <div class="small">Use the accounts stored in <b>users</b> table.</div>
      </form>
    </div>
  </div>
</body>
</html>