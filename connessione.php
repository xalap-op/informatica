<?php
session_start();

$host = 'localhost';
$dbname = 'eCommerce';
$username = 'root';
$password = '';

$db = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}
?>
