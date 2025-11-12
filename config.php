<?php
// DB: adjust only if your db/user/pass differ
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "vit_store";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("DB connection failed: " . $conn->connect_error); }

?>