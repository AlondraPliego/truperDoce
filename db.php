<?php
session_start();

if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'audit_user') {
    $dbuser = 'audit_user';
    $dbpass = 'Audit*2026';
} else {
    $dbuser = 'dev_user';
    $dbpass = 'User*2026';
}

$host   = 'localhost';
$dbname = 'truperDoce';

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
