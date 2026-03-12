<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "college_db"; // Same DB as CRUD

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>
