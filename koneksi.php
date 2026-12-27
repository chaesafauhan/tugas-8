<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "sql212.infinityfree.com"; // Ganti dengan MySQL Hostname InfinityFree
$username   = "if0_43772991";             // Ganti dengan MySQL Username InfinityFree
$password   = "cescesces29";   // Ganti dengan MySQL Password InfinityFree
$db         = "if0_43772991_myportofolio";// Ganti dengan MySQL Database Name InfinityFree

$conn = new mysqli($servername, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed : " . $conn->connect_error);
}
?>