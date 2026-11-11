<?php
// =========================================================
// Signal+ — Fiche détaillée d'un signalement
// =========================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: admin_dashboard.php');
    exit;
}

$message = '';

// --- Récupération préalable pour vérifier l'état actuel ---
$stmtPre = $pdo->prepare("SELECT * FROM signalement_anonym WHERE id = ?");
$stmtPre->execute([$id]);
$sActuel = $stmtPre->fetch();

if (!$sActuel) {
    header('Location: admin_dashboard.php');
    exit;
}

// --- Traitement des actions (mise à jour statut / urgence) ---
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nouveauStatut   = $_POST['statut'] ?? '';
    $nouvelleUrgence = $_POST['urgence'] ?? '';

    $statutsValides  = ['nouveau', 'en_cours', 'resolu'];
    $urgencesValides = ['faible', 'moyenne', 'elevee'];

    if (in_array($nouveauStatut, $statutsValides, true) && in_array($nouvelleUrgence, $urgencesValides, true)) {
        // Date de résolution fixée si résolu, ou conservée si déjà résolu, ou vidée si réouvert
        $dateResolution = $sActuel['date_resolution'];
        if ($nouveauStatut === 'resolu' && empty($dateResolution)) {
            $dateResolution = date('Y-m-d H:i:s');
        } elseif ($nouveauStatut !== 'resolu') {
            $dateResolution = null;
        }

        // Si l'urgence a été modifiée par l'admin, on trace qui l'a ajustée
        $urgenceAjusteePar = $sActuel['urgence_ajustee_par'];
        $urgenceAuto = (int)$sActuel['urgence_auto'];

        if ($nouvelleUrgence !== $sActuel['urgence']) {
            $urgenceAjusteePar = $_SESSION['admin_id'];
            $urgenceAuto = 0; // Ce n'est plus une décision purement automatique
        }

        $stmt = $pdo->prepare(
            "UPDATE signalement_anonym
             SET statut = :statut,
                 urgence = :urgence,
                 urgence_auto = :urgence_auto,
                 date_resolution = :date_resolution,
                 traite_par = :traite_par,
                 urgence_ajustee_par = :urgence_ajustee_par
             WHERE id = :id"
        );
        $stmt->execute([
            ':statut'              => $nouveauStatut,
            ':urgence'             => $nouvelleUrgence,
            ':urgence_auto'        => $urgenceAuto,
            ':date_resolution'     => $dateResolution,
            ':traite_par'          => $_SESSION['admin_id'],
            ':urgence_ajustee_par' => $urgenceAjusteePar,
            ':id'                  => $id
        ]);

        $descriptionLog = "mise à jour : statut → $nouveauStatut, urgence → $nouvelleUrgence";
        $log = $pdo->prepare(
            "INSERT INTO logs_admin (admin_id, signalement_id, action) VALUES (?, ?, ?)"
        );
        $log->execute([$_SESSION['admin_id'], $id, $descriptionLog]);

        $message = "Le signalement #$id a été mis à jour avec succès.";
    }
}

// --- Récupération complète avec les informations des administrateurs traitants ---
$stmt = $pdo->prepare(
    "SELECT s.*, 
            t.nom AS nom_traiteur,
            u.nom AS nom_ajusteur
     FROM signalement_anonym s
     LEFT JOIN administrateurs t ON s.traite_par = t.id
     LEFT JOIN administrateurs u ON s.urgence_ajustee_par = u.id
     WHERE s.id = ?"
);
$stmt->execute([$id]);
$s = $stmt->fetch();

// --- Historique des actions sur ce dossier depuis logs_admin ---
$logsStmt = $pdo->prepare(
    "SELECT l.action, l.date_action, a.nom AS admin_nom, a.role AS admin_role
     FROM logs_admin l
     JOIN administrateurs a ON l.admin_id = a.id
     WHERE l.signalement_id = ?
     ORDER BY l.date_action DESC"
);
$logsStmt->execute([$id]);
$historiqueLogs = $logsStmt->fetchAll();

// Libellés
$libellesType = [
    'harcelement'    => 'Harcèlement',
    'discrimination' => 'Discrimination',
    'physique'       => 'Violence physique',
    'autre'          => 'Autre incident',
];
$libellesLieu = [
    'ecole'  => 'Établissement scolaire / universitaire',
    'travail'=> 'Lieu de travail',
    'ligne'  => 'En ligne / réseaux sociaux',
    'autre'  => 'Autre lieu',
];
$libellesStatut = [
    'nouveau'  => 'Nouveau',
    'en_cours' => 'En cours de traitement',
    'resolu'   => 'Résolu / Clôturé',
];
$libellesUrgence = [
    'elevee'  => 'Urgence élevée',
    'moyenne' => 'Urgence moyenne',
    'faible'  => 'Urgence faible',
];

$pageActive = 'signalement';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signalement #<?= (int)$s['id'] ?> — Signal+</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<?php require_once 'admin_header.php'; ?>

<main class="wrap admin-detail">
  <div class="detail-nav-bar">
    <a href="admin_dashboard.php" class="back-link">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      Retour au tableau de bord
    </a>
    <span class="detail-dossier-num">Dossier anonyme #<?= (int)$s['id'] ?></span>
  </div>

  <?php if ($message): ?>
    <div class="admin-alert admin-success" role="alert"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="detail-grid">
    <!-- Colonne principale : contenu du témoignage -->
    <div class="detail-main-col">
      <div class="detail-card">
        <header class="detail-card-head">
          <div class="detail-badges-row">
            <span class="badge badge-urgence-<?= htmlspecialchars($s['urgence']) ?>">
              <?= htmlspecialchars($libellesUrgence[$s['urgence']] ?? $s['urgence']) ?>
            </span>
            <?php if (!empty($s['urgence_auto'])): ?>
              <span class="badge badge-auto" title="Niveau déterminé automatiquement par recherche de mots-clés dans les faits décrits">
                ⚡ Détectée par mots-clés
              </span>
            <?php endif; ?>
            <span class="badge badge-statut-<?= htmlspecialchars($s['statut']) ?>">
              <?= htmlspecialchars($libellesStatut[$s['statut']] ?? $s['statut']) ?>
            </span>
          </div>

          <h1>
            <?= htmlspecialchars($libellesType[$s['type_violence']] ?? $s['type_violence']) ?>
            <?php if ($s['type_violence'] === 'autre' && !empty($s['autre_precision'])): ?>
              — <span class="type-precision"><?= htmlspecialchars($s['autre_precision']) ?></span>
            <?php endif; ?>
          </h1>

          <div class="detail-meta-list">
            <div class="detail-meta-item">
              <strong>Lieu :</strong>
              <span><?= htmlspecialchars($libellesLieu[$s['lieu']] ?? $s['lieu']) ?></span>
            </div>
            <?php if (!empty($s['date_incident'])): ?>
              <div class="detail-meta-item">
                <strong>Date de l'incident :</strong>
                <span><?= htmlspecialchars(date('d/m/Y', strtotime($s['date_incident']))) ?></span>
              </div>
            <?php endif; ?>
            <div class="detail-meta-item">
              <strong>Reçu le :</strong>
              <span><?= htmlspecialchars(date('d/m/Y à H:i', strtotime($s['created_at']))) ?></span>
            </div>
            <?php if (!empty($s['nom_traiteur'])): ?>
              <div class="detail-meta-item">
                <strong>Pris en charge par :</strong>
                <span class="traiteur-tag"><?= htmlspecialchars($s['nom_traiteur']) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($s['nom_ajusteur'])): ?>
              <div class="detail-meta-item">
                <strong>Urgence réévaluée par :</strong>
                <span><?= htmlspecialchars($s['nom_ajusteur']) ?></span>
              </div>
            <?php endif; ?>
            <?php if (!empty($s['date_resolution'])): ?>
              <div class="detail-meta-item">
                <strong>Date de clôture :</strong>
                <span><?= htmlspecialchars(date('d/m/Y à H:i', strtotime($s['date_resolution']))) ?></span>
              </div>
            <?php endif; ?>
          </div>
        </header>

        <!-- Description écrite -->
        <?php if (!empty($s['faits'])): ?>
          <section class="detail-block">
            <h2>Description écrite des faits</h2>
            <div class="detail-text-box">
              <?= nl2br(htmlspecialchars($s['faits'])) ?>
            </div>
          </section>
        <?php endif; ?>

        <!-- Témoignage audio vocal -->
        <?php if (!empty($s['temoignage_audio'])): ?>
          <section class="detail-block">
            <h2>Témoignage vocal enregistré</h2>
            <div class="detail-audio-box">
              <audio controls class="detail-audio" preload="metadata">
                <source src="admin_audio.php?id=<?= (int)$s['id'] ?>">
                <source src="<?= htmlspecialchars($s['temoignage_audio']) ?>">
                Votre navigateur ne prend pas en charge la lecture audio directe.
              </audio>
              <p class="audio-security-notice">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="4" y="10" width="16" height="10" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3" stroke="currentColor" stroke-width="1.6"/></svg>
                Fichier sécurisé : lecture réservée aux administrateurs authentifiés.
              </p>
            </div>
          </section>
        <?php endif; ?>
      </div>

      <!-- Journal de traçabilité / logs du dossier -->
      <section class="detail-card detail-history-card">
        <h2>Historique des actions sur ce dossier</h2>
        <?php if (empty($historiqueLogs)): ?>
          <p class="hint">Aucune action consignée pour ce dossier pour le moment.</p>
        <?php else: ?>
          <div class="timeline">
            <?php foreach ($historiqueLogs as $log): ?>
              <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                  <p class="timeline-action">
                    <strong><?= htmlspecialchars($log['admin_nom']) ?></strong> : <?= htmlspecialchars($log['action']) ?>
                  </p>
                  <span class="timeline-date"><?= htmlspecialchars(date('d/m/Y à H:i:s', strtotime($log['date_action']))) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>

    <!-- Colonne latérale : formulaire d'action / statut -->
    <aside class="detail-side-col">
      <div class="detail-card detail-action-card">
        <h2>Traitement du dossier</h2>
        <p class="subtitle">Mettez à jour l'état d'avancement et le degré de criticité.</p>

        <form method="POST" class="detail-update-form">
          <div class="form-group">
            <label for="statut">Statut du dossier</label>
            <select name="statut" id="statut" required>
              <option value="nouveau"  <?= $s['statut'] === 'nouveau'  ? 'selected' : '' ?>>Nouveau</option>
              <option value="en_cours" <?= $s['statut'] === 'en_cours' ? 'selected' : '' ?>>En cours</option>
              <option value="resolu"   <?= $s['statut'] === 'resolu'   ? 'selected' : '' ?>>Résolu</option>
            </select>
          </div>

          <div class="form-group">
            <label for="urgence">
              Niveau d'urgence
              <?php if (!empty($s['urgence_auto'])): ?>
                <span class="hint-pill">Automatique</span>
              <?php endif; ?>
            </label>
            <select name="urgence" id="urgence" required>
              <option value="faible"  <?= $s['urgence'] === 'faible'  ? 'selected' : '' ?>>Faible</option>
              <option value="moyenne" <?= $s['urgence'] === 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
              <option value="elevee"  <?= $s['urgence'] === 'elevee'  ? 'selected' : '' ?>>Élevée</option>
            </select>
          </div>

          <?php if (!empty($s['date_resolution'])): ?>
            <div class="resolution-notice">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              <span>Résolu le <?= htmlspecialchars(date('d/m/Y à H:i', strtotime($s['date_resolution']))) ?></span>
            </div>
          <?php endif; ?>

          <button type="submit" class="btn btn-primary btn-block">Enregistrer les modifications</button>
        </form>
      </div>

      <div class="detail-card reminder-card">
        <h3>Rappel de déontologie</h3>
        <p>Ce signalement est strictement anonyme. Aucune recherche d'identité ne doit être entreprise hors réquisitions légales d'urgence vitale.</p>
      </div>
    </aside>
  </div>
</main>

</body>
</html>
