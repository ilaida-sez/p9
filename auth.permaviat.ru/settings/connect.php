<?php
$server = DB_HOST;
$user = DB_USER;
$password = DB_PASS;
$database = DB_NAME;

$mysqli = new mysqli($server, $user, $password, $database);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>