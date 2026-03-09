<?php
// config/db.php
$DB_HOST = "127.0.0.1";
$DB_USER = "root";
$DB_PASS = "";          // if your root has password, put it here
$DB_NAME = "fasttaxis_assignment"; // change if your DB name is different
$DB_PORT = 3306;        // change if your MySQL port is different

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if ($mysqli->connect_error) {
    die("DB Connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");