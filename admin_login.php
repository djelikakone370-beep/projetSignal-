<?php
session_start();
require_once 'db.php';

// Si déjà connecté, redirection directe vers le tableau de bord
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$erreur = '';

// Nettoyage et vérification de la protection anti-bruteforce (15 minutes, 5 tentatives max)
$tempsActuel   = time();
$dureeBlocage  = 900; // 15 minutes en secondes
$maxTentatives = 5;

if (!isset($_SESSION['login_tentatives']) || !is_array($_SESSION['login_tentatives'])) {
    $_SESSION['login_tentatives'] = [];
}
$_SESSION['login_tentatives'] = array_filter($_SESSION['login_tentatives'], function ($ts) use ($tempsActuel, $dureeBlocage) {
    return ($tempsActuel - $ts) < $dureeBlocage;
});

$sessionBloquee = count($_SESSION['login_tentatives']) >= $maxTentatives;
if ($sessionBloquee) {
    $tempsRestant = $dureeBlocage - ($tempsActuel - min($_SESSION['login_tentatives']));
    $minutes = max(1, ceil($tempsRestant / 60));
    $erreur = "Trop de tentatives infructueuses depuis ce navigateur. Veuillez patienter {$minutes} minute(s).";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$sessionBloquee) {
    // Légère temporisation pour freiner les attaques par dictionnaire automatisées
    usleep(250000); // 250ms

    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $mot_de_passe === '') {
        $erreur = "Merci de remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM administrateurs WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        // 1. Vérification si le compte ciblé est sous blocage temporaire
        $compteBloque = false;
        if ($admin && !empty($admin['bloque_jusqu_a'])) {
            $tsBloque = strtotime($admin['bloque_jusqu_a']);
            if ($tsBloque > $tempsActuel) {
                $compteBloque = true;
                $minutesCompte = max(1, ceil(($tsBloque - $tempsActuel) / 60));
                $erreur = "Compte temporairement bloqué suite à un trop grand nombre d'échecs. Réessayez dans {$minutesCompte} minute(s).";
            }
        }

        if (!$compteBloque) {
            // 2. Vérification si le compte a été désactivé
            if ($admin && (int)$admin['actif'] === 0) {
                $erreur = "Ce compte administrateur est désactivé. Veuillez contacter un super administrateur.";
            } elseif ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                // Succès : réinitialisation des compteurs et logs
                $update = $pdo->prepare(
                    "UPDATE administrateurs 
                     SET derniere_connexion = NOW(), tentatives_echouees = 0, bloque_jusqu_a = NULL 
                     WHERE id = ?"
                );
                $update->execute([$admin['id']]);

                $_SESSION['login_tentatives'] = [];
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_nom']  = $admin['nom'];
                $_SESSION['admin_role'] = $admin['role'];

                $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, 'connexion')");
                $log->execute([$admin['id']]);

                header('Location: admin_dashboard.php');
                exit;
            } else {
                // Échec : incrément des tentatives en session et en base
                $_SESSION['login_tentatives'][] = $tempsActuel;

                if ($admin) {
                    $nouvellesTentatives = (int)$admin['tentatives_echouees'] + 1;
                    if ($nouvellesTentatives >= $maxTentatives) {
                        $lockStmt = $pdo->prepare(
                            "UPDATE administrateurs 
                             SET tentatives_echouees = ?, bloque_jusqu_a = DATE_ADD(NOW(), INTERVAL 15 MINUTE) 
                             WHERE id = ?"
                        );
                        $lockStmt->execute([$nouvellesTentatives, $admin['id']]);

                        $log = $pdo->prepare("INSERT INTO logs_admin (admin_id, action) VALUES (?, 'blocage_bruteforce_compte')");
                        $log->execute([$admin['id']]);

                        $erreur = "Trop de tentatives infructueuses. Ce compte est temporairement bloqué pendant 15 minutes.";
                    } else {
                        $upStmt = $pdo->prepare("UPDATE administrateurs SET tentatives_echouees = ? WHERE id = ?");
                        $upStmt->execute([$nouvellesTentatives, $admin['id']]);
                        $restantes = $maxTentatives - $nouvellesTentatives;
                        $erreur = "Email ou mot de passe incorrect. ($restantes tentative(s) restante(s) avant blocage)";
                    }
                } else {
                    $erreur = "Email ou mot de passe incorrect.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion administrateur — Signal+</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">
</head>
<body class="admin-body">

<header class="site-header">
  <div class="wrap">
    <a href="index.php" class="brand">
      <span class="brand-badge">
        <svg class="brand-mark" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" fill="#FFFFFF"/>
        </svg>
      </span>
      <span class="brand-word">Signal<span class="brand-plus">+</span></span>
    </a>
    <span class="header-note">
      <span class="header-note-dot"></span>
      Espace administrateur
    </span>
  </div>
</header>

<div class="admin-login-wrap">
  <div class="admin-login-box">
    <h1>Connexion</h1>
    <p class="subtitle">Accès réservé à l'équipe habilitée à traiter les signalements.</p>

    <?php if ($erreur): ?>
      <div class="admin-erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="admin_login.php" novalidate>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required autofocus>

      <label for="mot_de_passe">Mot de passe</label>
      <input type="password" id="mot_de_passe" name="mot_de_passe" required>

      <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
    </form>
  </div>
</div>

</body>
</html>

