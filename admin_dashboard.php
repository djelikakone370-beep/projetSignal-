<?php
// =========================================================
// Signal+ — Tableau de bord administrateur
// =========================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

// Protection : accès réservé aux admins connectés
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// --- Filtres (statut & urgence & recherche) ---
$statutsValides = ['nouveau', 'en_cours', 'resolu'];
$filtreStatut = $_GET['statut'] ?? '';
if (!in_array($filtreStatut, $statutsValides, true)) {
    $filtreStatut = '';
}

$urgencesValides = ['elevee', 'moyenne', 'faible'];
$filtreUrgence = $_GET['urgence'] ?? '';
if (!in_array($filtreUrgence, $urgencesValides, true)) {
    $filtreUrgence = '';
}

$recherche = trim($_GET['q'] ?? '');

// --- Requête des signalements ---
$conditions = [];
$params = [];

if ($filtreStatut !== '') {
    $conditions[] = "s.statut = :statut";
    $params[':statut'] = $filtreStatut;
}

if ($filtreUrgence !== '') {
    $conditions[] = "s.urgence = :urgence";
    $params[':urgence'] = $filtreUrgence;
}

if ($recherche !== '') {
    $conditions[] = "(s.faits LIKE :recherche OR s.autre_precision LIKE :recherche)";
    $params[':recherche'] = '%' . $recherche . '%';
}

$sql = "SELECT s.id, s.type_violence, s.autre_precision, s.lieu, s.date_incident, s.faits,
               s.temoignage_audio, s.statut, s.urgence, s.urgence_auto, s.created_at,
               t.nom AS nom_traiteur
        FROM signalement_anonym s
        LEFT JOIN administrateurs t ON s.traite_par = t.id";

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY
            FIELD(s.urgence, 'elevee', 'moyenne', 'faible'),
            s.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$signalements = $stmt->fetchAll();

// --- Statistiques pour les compteurs et KPIs ---
$compteurs = $pdo->query(
    "SELECT statut, COUNT(*) AS total FROM signalement_anonym GROUP BY statut"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$totalTous = array_sum($compteurs);

$compteurUrgences = $pdo->query(
    "SELECT urgence, COUNT(*) AS total FROM signalement_anonym GROUP BY urgence"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$totalVocaux = (int)$pdo->query(
    "SELECT COUNT(*) FROM signalement_anonym WHERE temoignage_audio IS NOT NULL"
)->fetchColumn();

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
    'elevee'  => 'Urgence élevée',
    'moyenne' => 'Urgence moyenne',
    'faible'  => 'Urgence faible',
];

$pageActive = 'dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tableau de bord — Signal+</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<?php require_once 'admin_header.php'; ?>

<main class="wrap admin-dashboard">
  <div class="dash-head">
    <div class="dash-head-text">
      <h1>Tableau de bord</h1>
      <p class="subtitle">Gestion et priorisation des signalements par degré d'urgence et date de réception.</p>
    </div>
  </div>

  <!-- Métriques rapides du dashboard -->
  <div class="stats-cards mb-4">
    <div class="stat-card">
      <strong><?= (int)$totalTous ?></strong>
      <span>Total signalements</span>
    </div>
    <div class="stat-card stat-card-new">
      <strong><?= (int)($compteurs['nouveau'] ?? 0) ?></strong>
      <span>À traiter (nouveaux)</span>
    </div>
    <div class="stat-card stat-card-urgent">
      <strong><?= (int)($compteurUrgences['elevee'] ?? 0) ?></strong>
      <span>Urgences élevées</span>
    </div>
    <div class="stat-card">
      <strong><?= $totalVocaux ?></strong>
      <span>Témoignages vocaux</span>
    </div>
  </div>

  <!-- Barre de filtres & recherche -->
  <div class="dash-toolbar">
    <nav class="dash-filters" aria-label="Filtrer par statut">
      <a href="admin_dashboard.php<?= $filtreUrgence ? '?urgence=' . urlencode($filtreUrgence) : '' ?>" class="filter-chip <?= $filtreStatut === '' ? 'active' : '' ?>">
        Tous <span class="chip-count"><?= (int)$totalTous ?></span>
      </a>
      <a href="admin_dashboard.php?statut=nouveau<?= $filtreUrgence ? '&urgence=' . urlencode($filtreUrgence) : '' ?>" class="filter-chip <?= $filtreStatut === 'nouveau' ? 'active' : '' ?>">
        Nouveaux <span class="chip-count"><?= (int)($compteurs['nouveau'] ?? 0) ?></span>
      </a>
      <a href="admin_dashboard.php?statut=en_cours<?= $filtreUrgence ? '&urgence=' . urlencode($filtreUrgence) : '' ?>" class="filter-chip <?= $filtreStatut === 'en_cours' ? 'active' : '' ?>">
        En cours <span class="chip-count"><?= (int)($compteurs['en_cours'] ?? 0) ?></span>
      </a>
      <a href="admin_dashboard.php?statut=resolu<?= $filtreUrgence ? '&urgence=' . urlencode($filtreUrgence) : '' ?>" class="filter-chip <?= $filtreStatut === 'resolu' ? 'active' : '' ?>">
        Résolus <span class="chip-count"><?= (int)($compteurs['resolu'] ?? 0) ?></span>
      </a>
    </nav>

    <form method="GET" action="admin_dashboard.php" class="dash-search-form">
      <?php if ($filtreStatut): ?>
        <input type="hidden" name="statut" value="<?= htmlspecialchars($filtreStatut) ?>">
      <?php endif; ?>
      <?php if ($filtreUrgence): ?>
        <input type="hidden" name="urgence" value="<?= htmlspecialchars($filtreUrgence) ?>">
      <?php endif; ?>
      <div class="search-input-wrap">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        <input type="search" name="q" value="<?= htmlspecialchars($recherche) ?>" placeholder="Rechercher par mot-clé..." class="search-input">
        <?php if ($recherche !== ''): ?>
          <a href="admin_dashboard.php<?= $filtreStatut ? '?statut=' . urlencode($filtreStatut) : '' ?>" class="search-clear" title="Effacer la recherche">✕</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <?php if (empty($signalements)): ?>
    <div class="dash-empty">
      <svg class="empty-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      <h3>Aucun signalement trouvé</h3>
      <p>Aucun dossier ne correspond aux critères de filtre actuellement sélectionnés.</p>
      <?php if ($filtreStatut !== '' || $filtreUrgence !== '' || $recherche !== ''): ?>
        <a href="admin_dashboard.php" class="btn btn-ghost btn-sm">Réinitialiser les filtres</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="signalement-list">
      <?php foreach ($signalements as $s): ?>
        <a href="admin_signalement.php?id=<?= (int)$s['id'] ?>" class="signalement-card signalement-card-urgence-<?= htmlspecialchars($s['urgence']) ?>">
          <div class="signalement-card-main">
            <div class="signalement-card-top">
              <span class="badge badge-urgence-<?= htmlspecialchars($s['urgence']) ?>">
                <?= htmlspecialchars($libellesUrgence[$s['urgence']] ?? $s['urgence']) ?>
              </span>
              <?php if (!empty($s['urgence_auto'])): ?>
                <span class="badge badge-auto" title="Niveau d'urgence détecté automatiquement à partir des mots-clés du signalement">
                  ⚡ Auto-détectée
                </span>
              <?php endif; ?>
              <span class="badge badge-statut-<?= htmlspecialchars($s['statut']) ?>">
                <?= htmlspecialchars($libellesStatut[$s['statut']] ?? $s['statut']) ?>
              </span>
              <?php if (!empty($s['temoignage_audio'])): ?>
                <span class="badge badge-audio">🎙️ Témoignage vocal</span>
              <?php endif; ?>
            </div>

            <h3>
              <?= htmlspecialchars($libellesType[$s['type_violence']] ?? $s['type_violence']) ?>
              <?php if ($s['type_violence'] === 'autre' && !empty($s['autre_precision'])): ?>
                — <?= htmlspecialchars($s['autre_precision']) ?>
              <?php endif; ?>
            </h3>

            <p class="signalement-card-meta">
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                <?= htmlspecialchars($libellesLieu[$s['lieu']] ?? $s['lieu']) ?>
              </span>
              <?php if (!empty($s['date_incident'])): ?>
                <span class="meta-item">
                  <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="1.6"/></svg>
                  Incident : <?= htmlspecialchars(date('d/m/Y', strtotime($s['date_incident']))) ?>
                </span>
              <?php endif; ?>
              <span class="meta-item">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                Reçu le <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($s['created_at']))) ?>
              </span>
              <?php if (!empty($s['nom_traiteur'])): ?>
                <span class="meta-item meta-traiteur">
                  <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.6"/></svg>
                  Suivi par : <?= htmlspecialchars($s['nom_traiteur']) ?>
                </span>
              <?php endif; ?>
            </p>

            <?php if (!empty($s['faits'])): ?>
              <p class="signalement-card-excerpt">
                <?= htmlspecialchars(mb_strimwidth($s['faits'], 0, 160, '…')) ?>
              </p>
            <?php endif; ?>
          </div>
          <span class="signalement-card-arrow" aria-hidden="true">→</span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

</body>
</html>
