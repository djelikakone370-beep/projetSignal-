<?php
// =========================================================
// Signal+ — Gestion des comptes administrateurs
// Réservé exclusivement aux super-administrateurs
// =========================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

// Protection : authentification requise
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Seul un super_admin a accès à cette section
if (($_SESSION['admin_role'] ?? '') !== 'super_admin') {
    header('Location: admin_dashboard.php');
    exit;
}

$message = '';
$erreur  = '';

// --- Traitement des actions (création, activation, désactivation, réinitialisation) ---
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'creer') {
        $nom         = trim($_POST['nom'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $motDePasse  = $_POST['mot_de_passe'] ?? '';
        $role        = $_POST['role'] ?? 'admin';

        $rolesValides = ['admin', 'super_admin'];

        if ($nom === '' || $email === '' || $motDePasse === '') {
            $erreur = "Veuillez remplir tous les champs du formulaire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Le format de l'adresse email est invalide.";
        } elseif (mb_strlen($motDePasse) < 8) {
            $erreur = "Le mot de passe doit comporter au moins 8 caractères.";
        } elseif (!in_array($role, $rolesValides, true)) {
            $erreur = "Rôle administrateur invalide.";
        } else {
            // Vérifier l'unicité de l'email
            $check = $pdo->prepare("SELECT id FROM administrateurs WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $erreur = "Cette adresse email est déjà associée à un compte administrateur.";
            } else {
                $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare(
                    "INSERT INTO administrateurs (nom, email, mot_de_passe, role, actif)
                     VALUES (?, ?, ?, ?, 1)"
                );
                $stmt->execute([$nom, $email, $hash, $role]);
                $nouvelId = $pdo->lastInsertId();

                $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, ?)");
                $log->execute([$_SESSION['admin_id'], "création compte admin #$nouvelId ($email, rôle $role)"]);

                $message = "Le compte pour « " . htmlspecialchars($nom) . " » a été créé avec succès.";
            }
        }
    } elseif ($action === 'toggle_actif') {
        $idCible = (int)($_POST['admin_id'] ?? 0);

        if ($idCible === (int)$_SESSION['admin_id']) {
            $erreur = "Vous ne pouvez pas désactiver votre propre compte.";
        } elseif ($idCible > 0) {
            $stmt = $pdo->prepare("SELECT nom, actif, role FROM administrateurs WHERE id = ?");
            $stmt->execute([$idCible]);
            $cible = $stmt->fetch();

            if ($cible) {
                $nouvelEtat = $cible['actif'] ? 0 : 1;
                $up = $pdo->prepare("UPDATE administrateurs SET actif = ? WHERE id = ?");
                $up->execute([$nouvelEtat, $idCible]);

                $texteAction = $nouvelEtat ? "activation_compte_admin" : "désactivation_compte_admin";
                $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, ?)");
                $log->execute([$_SESSION['admin_id'], "$texteAction #$idCible ({$cible['nom']})"]);

                $message = "Le statut du compte de « " . htmlspecialchars($cible['nom']) . " » a été mis à jour.";
            }
        }
    } elseif ($action === 'changer_role') {
        $idCible     = (int)($_POST['admin_id'] ?? 0);
        $nouveauRole = $_POST['nouveau_role'] ?? '';
        $rolesValides = ['admin', 'super_admin'];

        if (!in_array($nouveauRole, $rolesValides, true)) {
            $erreur = "Rôle sélectionné invalide.";
        } elseif ($idCible === (int)$_SESSION['admin_id'] && $nouveauRole !== 'super_admin') {
            $erreur = "Vous ne pouvez pas retirer vos propres droits de super-administrateur.";
        } elseif ($idCible > 0) {
            $stmt = $pdo->prepare("SELECT nom FROM administrateurs WHERE id = ?");
            $stmt->execute([$idCible]);
            $cible = $stmt->fetch();

            if ($cible) {
                $up = $pdo->prepare("UPDATE administrateurs SET role = ? WHERE id = ?");
                $up->execute([$nouveauRole, $idCible]);

                $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, ?)");
                $log->execute([$_SESSION['admin_id'], "changement_role #$idCible ({$cible['nom']} -> $nouveauRole)"]);

                $message = "Le rôle de « " . htmlspecialchars($cible['nom']) . " » a été modifié vers " . ($nouveauRole === 'super_admin' ? 'Super Admin' : 'Admin') . ".";
            }
        }
    } elseif ($action === 'reset_mdp') {
        $idCible         = (int)($_POST['admin_id'] ?? 0);
        $nouveauMdp      = $_POST['nouveau_mot_de_passe'] ?? '';

        if (mb_strlen($nouveauMdp) < 8) {
            $erreur = "Le nouveau mot de passe doit comporter au moins 8 caractères.";
        } elseif ($idCible > 0) {
            $stmt = $pdo->prepare("SELECT nom FROM administrateurs WHERE id = ?");
            $stmt->execute([$idCible]);
            $cible = $stmt->fetch();

            if ($cible) {
                $hash = password_hash($nouveauMdp, PASSWORD_DEFAULT);
                $up = $pdo->prepare("UPDATE administrateurs SET mot_de_passe = ?, tentatives_echouees = 0, bloque_jusqu_a = NULL WHERE id = ?");
                $up->execute([$hash, $idCible]);

                $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, ?)");
                $log->execute([$_SESSION['admin_id'], "reinitialisation_mdp #$idCible ({$cible['nom']})"]);

                $message = "Le mot de passe de « " . htmlspecialchars($cible['nom']) . " » a été réinitialisé.";
            }
        }
    }
}

// Récupération de tous les administrateurs
$admins = $pdo->query(
    "SELECT id, nom, email, role, date_creation, derniere_connexion, actif, tentatives_echouees, bloque_jusqu_a
     FROM administrateurs
     ORDER BY (role = 'super_admin') DESC, actif DESC, nom ASC"
)->fetchAll();

// Statistiques rapides
$totalAdmins      = count($admins);
$totalActifs      = count(array_filter($admins, fn($a) => (int)$a['actif'] === 1));
$totalSuperAdmins = count(array_filter($admins, fn($a) => $a['role'] === 'super_admin'));

$pageActive = 'comptes';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des comptes — Signal+</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<?php require_once 'admin_header.php'; ?>

<main class="wrap admin-comptes">
  <div class="dash-head">
    <div class="dash-head-text">
      <h1>Gestion des comptes administrateurs</h1>
      <p class="subtitle">Espace réservé aux super-administrateurs pour créer, activer ou révoquer les accès de l'équipe.</p>
    </div>
  </div>

  <?php if ($message): ?>
    <div class="admin-alert admin-success" role="alert"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <?php if ($erreur): ?>
    <div class="admin-alert admin-erreur" role="alert"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <!-- Compteurs d'équipe -->
  <div class="stats-cards mb-4">
    <div class="stat-card">
      <strong><?= $totalAdmins ?></strong>
      <span>Comptes au total</span>
    </div>
    <div class="stat-card">
      <strong><?= $totalActifs ?></strong>
      <span>Comptes actifs</span>
    </div>
    <div class="stat-card">
      <strong><?= $totalAdmins - $totalActifs ?></strong>
      <span>Comptes désactivés</span>
    </div>
    <div class="stat-card">
      <strong><?= $totalSuperAdmins ?></strong>
      <span>Super-administrateurs</span>
    </div>
  </div>

  <div class="comptes-layout">
    <!-- Liste des comptes existants -->
    <section class="comptes-list-card">
      <div class="card-header">
        <h2>Membres de l'équipe habilitée</h2>
        <span class="badge badge-neutral"><?= $totalAdmins ?> utilisateur(s)</span>
      </div>

      <div class="table-responsive">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Administrateur</th>
              <th>Rôle</th>
              <th>Statut</th>
              <th>Dernière connexion</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($admins as $a): 
              $isCurrentUser = ((int)$a['id'] === (int)$_SESSION['admin_id']);
              $isBloque = !empty($a['bloque_jusqu_a']) && strtotime($a['bloque_jusqu_a']) > time();
            ?>
              <tr class="<?= !$a['actif'] ? 'is-disabled' : '' ?>">
                <td>
                  <div class="user-cell">
                    <span class="user-avatar" aria-hidden="true">
                      <?= strtoupper(mb_substr($a['nom'], 0, 1)) ?>
                    </span>
                    <div>
                      <strong>
                        <?= htmlspecialchars($a['nom']) ?>
                        <?php if ($isCurrentUser): ?>
                          <span class="badge badge-you">Vous</span>
                        <?php endif; ?>
                      </strong>
                      <span class="user-email"><?= htmlspecialchars($a['email']) ?></span>
                    </div>
                  </div>
                </td>
                <td>
                  <form method="POST" class="role-form">
                    <input type="hidden" name="action" value="changer_role">
                    <input type="hidden" name="admin_id" value="<?= (int)$a['id'] ?>">
                    <select name="nouveau_role" class="select-sm" onchange="this.form.submit()" <?= $isCurrentUser ? 'disabled title=\"Vous ne pouvez pas modifier votre propre rôle\"' : '' ?>>
                      <option value="admin" <?= $a['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                      <option value="super_admin" <?= $a['role'] === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                    </select>
                  </form>
                </td>
                <td>
                  <?php if (!$a['actif']): ?>
                    <span class="badge badge-statut-desactive">Désactivé</span>
                  <?php elseif ($isBloque): ?>
                    <span class="badge badge-statut-bloque" title="Verrouillé suite à trop d'échecs de connexion">Bloqué (15 min)</span>
                  <?php else: ?>
                    <span class="badge badge-statut-actif">Actif</span>
                  <?php endif; ?>
                </td>
                <td class="cell-muted">
                  <?= !empty($a['derniere_connexion']) ? htmlspecialchars(date('d/m/Y à H:i', strtotime($a['derniere_connexion']))) : 'Jamais connecté' ?>
                </td>
                <td>
                  <div class="table-actions">
                    <!-- Bouton Activer / Désactiver -->
                    <?php if (!$isCurrentUser): ?>
                      <form method="POST" onsubmit="return confirm('Confirmer le changement de statut pour cet administrateur ?');">
                        <input type="hidden" name="action" value="toggle_actif">
                        <input type="hidden" name="admin_id" value="<?= (int)$a['id'] ?>">
                        <?php if ($a['actif']): ?>
                          <button type="submit" class="btn btn-outline-danger btn-xs" title="Désactiver le compte">
                            Désactiver
                          </button>
                        <?php else: ?>
                          <button type="submit" class="btn btn-outline-success btn-xs" title="Réactiver le compte">
                            Réactiver
                          </button>
                        <?php endif; ?>
                      </form>
                    <?php else: ?>
                      <span class="hint">—</span>
                    <?php endif; ?>

                    <!-- Bouton réinitialiser mot de passe (ouvre un petit formulaire déroulant) -->
                    <details class="reset-dropdown">
                      <summary class="btn btn-ghost btn-xs">Mot de passe</summary>
                      <form method="POST" class="reset-form-pop">
                        <input type="hidden" name="action" value="reset_mdp">
                        <input type="hidden" name="admin_id" value="<?= (int)$a['id'] ?>">
                        <label for="mdp_<?= $a['id'] ?>">Nouveau mot de passe (min 8 car.)</label>
                        <input type="password" id="mdp_<?= $a['id'] ?>" name="nouveau_mot_de_passe" minlength="8" required placeholder="Nouveau mot de passe">
                        <button type="submit" class="btn btn-primary btn-xs">Appliquer</button>
                      </form>
                    </details>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Formulaire d'ajout d'administrateur -->
    <aside class="comptes-add-card">
      <h2>Ajouter un administrateur</h2>
      <p class="subtitle">Créez un nouvel accès pour un membre habilité de l'équipe.</p>

      <form method="POST" class="add-admin-form">
        <input type="hidden" name="action" value="creer">

        <div class="form-group">
          <label for="nom">Nom complet</label>
          <input type="text" id="nom" name="nom" required placeholder="ex. Marie Dupont">
        </div>

        <div class="form-group">
          <label for="email">Adresse email professionnelle</label>
          <input type="email" id="email" name="email" required placeholder="ex. marie.dupont@organisation.org">
        </div>

        <div class="form-group">
          <label for="mot_de_passe">Mot de passe provisoire</label>
          <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required placeholder="8 caractères minimum">
          <span class="hint">Stocké de façon sécurisée avec hachage bcrypt (password_hash).</span>
        </div>

        <div class="form-group">
          <label for="role">Rôle et permissions</label>
          <select id="role" name="role" required>
            <option value="admin">Admin (gestion et traitement des signalements)</option>
            <option value="super_admin">Super Admin (accès complet + gestion des comptes)</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Créer le compte</button>
      </form>
    </aside>
  </div>
</main>

</body>
</html>
