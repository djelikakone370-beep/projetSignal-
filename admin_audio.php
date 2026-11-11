<?php
// =========================================================
// Signal+ — Flux audio sécurisé pour l'espace administrateur
// Seul un administrateur connecté peut écouter un enregistrement
// =========================================================
session_start();

if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Accès interdit : session administrateur requise.');
}

require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit('Paramètre invalide.');
}

$stmt = $pdo->prepare("SELECT temoignage_audio FROM signalement_anonym WHERE id = ?");
$stmt->execute([$id]);
$signalement = $stmt->fetch();

if (!$signalement || empty($signalement['temoignage_audio'])) {
    http_response_code(404);
    exit('Témoignage audio introuvable.');
}

$cheminFichier = __DIR__ . '/' . $signalement['temoignage_audio'];

// Sécurité anti-traversée de répertoire
$dossierAutorise = realpath(__DIR__ . '/temoignages_audio');
$cheminReel = realpath($cheminFichier);

if ($cheminReel === false || !str_starts_with($cheminReel, $dossierAutorise) || !is_file($cheminReel)) {
    http_response_code(404);
    exit('Fichier introuvable sur le serveur.');
}

$mimes = [
    'webm' => 'audio/webm',
    'ogg'  => 'audio/ogg',
    'm4a'  => 'audio/mp4',
    'mp3'  => 'audio/mpeg'
];

$extension = strtolower(pathinfo($cheminReel, PATHINFO_EXTENSION));
$mimeType = $mimes[$extension] ?? 'application/octet-stream';

$taille = filesize($cheminReel);

// Support des entêtes Range (pour la navigation dans le lecteur audio)
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . $taille);
header('Accept-Ranges: bytes');
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');

readfile($cheminReel);
exit;
