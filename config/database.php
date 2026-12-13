<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "campus_vibe";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($host, $username, $password, $dbname);
$conn->set_charset("utf8mb4");
