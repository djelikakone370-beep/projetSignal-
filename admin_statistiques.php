<?php
// =========================================================
// Signal+ — Statistiques globales de l'espace administrateur
// =========================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// --- Totaux généraux ---
$totalSignalements = (int)$pdo->query("SELECT COUNT(*) FROM signalement_anonym")->fetchColumn();

$parStatut = $pdo->query(
    "SELECT statut, COUNT(*) AS total FROM signalement_anonym GROUP BY statut"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$parUrgence = $pdo->query(
    "SELECT urgence, COUNT(*) AS total FROM signalement_anonym GROUP BY urgence"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$parType = $pdo->query(
    "SELECT type_violence, COUNT(*) AS total FROM signalement_anonym GROUP BY type_violence ORDER BY total DESC"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$parLieu = $pdo->query(
    "SELECT lieu, COUNT(*) AS total FROM signalement_anonym GROUP BY lieu ORDER BY total DESC"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$avecAudio = (int)$pdo->query(
    "SELECT COUNT(*) FROM signalement_anonym WHERE temoignage_audio IS NOT NULL"
)->fetchColumn();

$urgencesAutoCount = (int)$pdo->query(
    "SELECT COUNT(*) FROM signalement_anonym WHERE urgence_auto = 1"
)->fetchColumn();

// --- 7 derniers jours (tendance récente) ---
$parJour = $pdo->query(
    "SELECT DATE(created_at) AS jour, COUNT(*) AS total
     FROM signalement_anonym
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY DATE(created_at)"
)->fetchAll(PDO::FETCH_KEY_PAIR);

// Compléter les 7 derniers jours
$derniersJours = [];
for ($i = 6; $i >= 0; $i--) {
    $jour = date('Y-m-d', strtotime("-$i day"));
    $derniersJours[$jour] = (int)($parJour[$jour] ?? 0);
}
$maxJour = max(1, max($derniersJours));

// --- Libellés lisibles ---
$libellesType = [
    'harcelement'    => 'Harcèlement',
    'discrimination' => 'Discrimination',
    'physique'       => 'Violence physique',
    'autre'          => 'Autre incident',
];
$libellesLieu = [
    'ecole'  => 'Établissement scolaire / universitaire',
    'travail'=> 'Lieu de travail',
    'ligne'  => 'En ligne / réseaux',
    'autre'  => 'Autre lieu',
];
$libellesStatut = [
    'nouveau'  => 'Nouveau',
    'en_cours' => 'En cours',
    'resolu'   => 'Résolu',
];
$libellesUrgence = [
    'elevee'  => 'Élevée',
    'moyenne' => 'Moyenne',
    'faible'  => 'Faible',
];

function pourcentage($valeur, $total) {
    return $total > 0 ? round(($valeur / $total) * 100) : 0;
}

$pageActive = 'statistiques';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Statistiques — Signal+</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<?php require_once 'admin_header.php'; ?>

<main class="wrap admin-stats">
  <div class="dash-head">
    <div class="dash-head-text">
      <h1>Statistiques &amp; Rapports d'activité</h1>
      <p class="subtitle">Vue d'ensemble analytique des signalements reçus et de leur traitement.</p>
    </div>
  </div>

  <!-- Compteurs principaux -->
  <div class="stats-cards mb-4">
    <div class="stat-card">
      <strong><?= $totalSignalements ?></strong>
      <span>Signalements au total</span>
    </div>
    <div class="stat-card stat-card-new">
      <strong><?= (int)($parStatut['nouveau'] ?? 0) ?></strong>
      <span>Nouveaux dossiers</span>
    </div>
    <div class="stat-card">
      <strong><?= (int)($parStatut['en_cours'] ?? 0) ?></strong>
      <span>En cours d'instruction</span>
    </div>
    <div class="stat-card stat-card-resolved">
      <strong><?= (int)($parStatut['resolu'] ?? 0) ?></strong>
      <span>Dossiers résolus</span>
    </div>
    <div class="stat-card">
      <strong><?= $avecAudio ?></strong>
      <span>Témoignages vocaux</span>
    </div>
    <div class="stat-card">
      <strong><?= $urgencesAutoCount ?></strong>
      <span>Urgences auto-détectées</span>
    </div>
  </div>

  <!-- Graphique des 7 derniers jours -->
  <section class="stats-card-full mb-4">
    <div class="card-header">
      <div>
        <h2>Tendance des 7 derniers jours</h2>
        <p class="subtitle">Flux quotidien des signalements transmis par les usagers.</p>
      </div>
      <span class="badge badge-neutral">Semaine glissante</span>
    </div>
    <div class="stats-daybars">
      <?php foreach ($derniersJours as $jour => $total): ?>
        <div class="daybar">
          <div class="daybar-track">
            <div class="daybar-fill" style="height: <?= max(6, pourcentage($total, $maxJour)) ?>%;"></div>
          </div>
          <span class="daybar-count"><?= $total ?></span>
          <span class="daybar-label"><?= htmlspecialchars(date('d/m', strtotime($jour))) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="stats-grid">
    <!-- Répartition par niveau d'urgence -->
    <section class="stats-card">
      <div class="card-header">
        <h2>Par niveau d'urgence</h2>
      </div>
      <div class="stats-bars-list">
        <?php foreach (['elevee', 'moyenne', 'faible'] as $niveau): 
          $total = (int)($parUrgence[$niveau] ?? 0);
          $pct = pourcentage($total, $totalSignalements);
        ?>
          <div class="stats-bar-row">
            <div class="stats-bar-header">
              <span class="badge badge-urgence-<?= $niveau ?>"><?= $libellesUrgence[$niveau] ?></span>
              <span class="stats-bar-value"><strong><?= $total ?></strong> <span class="pct">(<?= $pct ?>%)</span></span>
            </div>
            <div class="stats-bar-track">
              <div class="stats-bar-fill stats-bar-urgence-<?= $niveau ?>" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Répartition par statut -->
    <section class="stats-card">
      <div class="card-header">
        <h2>Par statut de traitement</h2>
      </div>
      <div class="stats-bars-list">
        <?php foreach (['nouveau', 'en_cours', 'resolu'] as $statut): 
          $total = (int)($parStatut[$statut] ?? 0);
          $pct = pourcentage($total, $totalSignalements);
        ?>
          <div class="stats-bar-row">
            <div class="stats-bar-header">
              <span class="badge badge-statut-<?= $statut ?>"><?= $libellesStatut[$statut] ?></span>
              <span class="stats-bar-value"><strong><?= $total ?></strong> <span class="pct">(<?= $pct ?>%)</span></span>
            </div>
            <div class="stats-bar-track">
              <div class="stats-bar-fill stats-bar-statut-<?= $statut ?>" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Répartition par type de violence -->
    <section class="stats-card">
      <div class="card-header">
        <h2>Par type de violence</h2>
      </div>
      <div class="stats-bars-list">
        <?php foreach ($parType as $type => $total): 
          $pct = pourcentage($total, $totalSignalements);
        ?>
          <div class="stats-bar-row">
            <div class="stats-bar-header">
              <span class="stats-bar-label"><?= htmlspecialchars($libellesType[$type] ?? $type) ?></span>
              <span class="stats-bar-value"><strong><?= $total ?></strong> <span class="pct">(<?= $pct ?>%)</span></span>
            </div>
            <div class="stats-bar-track">
              <div class="stats-bar-fill stats-bar-primary" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Répartition par lieu -->
    <section class="stats-card">
      <div class="card-header">
        <h2>Par lieu de survenue</h2>
      </div>
      <div class="stats-bars-list">
        <?php foreach ($parLieu as $lieu => $total): 
          $pct = pourcentage($total, $totalSignalements);
        ?>
          <div class="stats-bar-row">
            <div class="stats-bar-header">
              <span class="stats-bar-label"><?= htmlspecialchars($libellesLieu[$lieu] ?? $lieu) ?></span>
              <span class="stats-bar-value"><strong><?= $total ?></strong> <span class="pct">(<?= $pct ?>%)</span></span>
            </div>
            <div class="stats-bar-track">
              <div class="stats-bar-fill stats-bar-accent" style="width: <?= $pct ?>%;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>

</body>
</html>
