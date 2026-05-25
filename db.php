<?php
session_start();
    $dbuser = 'dev_user';
    $dbpass = 'Dev*2026';

$host   = 'localhost';
$dbname = 'truperDoce';

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
// Produccion - truperDoce VPS 157.230.230.88