<?php
// public/make_hash.php

// Change the password inside the quotes if you want
$password = "driver123";

// Generate bcrypt hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Password:</h3> $password";
echo "<h3>Generated Hash:</h3>";
echo "<textarea rows='3' cols='80'>$hash</textarea>";
?>