<?php
// ============================================
// Connexion à la base de données — Signal+ (admin)
// Mêmes identifiants que dans traitement.php
// ============================================

$host     = 'localhost';
$dbname   = 'plateforme_signalement';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}
