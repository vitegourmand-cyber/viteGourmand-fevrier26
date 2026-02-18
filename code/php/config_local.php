<?php
// DÉVELOPPEMENT LOCAL
$host = 'localhost';
$dbname = 'viteGourmand';
$username = 'root';
$password = 'root';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, $options);
} catch (PDOException $e) {
    die("Erreur de connexion (LOCAL) : " . $e->getMessage());
}
?>