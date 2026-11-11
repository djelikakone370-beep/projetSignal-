<?php
// =========================================================
// Signal+ — En-tête partagé de l'espace administrateur
// Nécessite une session démarrée et $_SESSION['admin_id']
// =========================================================
if (empty($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$pageActive = $pageActive ?? '';
$adminRole  = $_SESSION['admin_role'] ?? 'admin';
$adminNom   = $_SESSION['admin_nom'] ?? 'Administrateur';
$estSuperAdmin = ($adminRole === 'super_admin');
?>
<header class="site-header admin-header">
  <div class="wrap admin-header-wrap">
    <div class="admin-brand-group">
      <a href="admin_dashboard.php" class="brand" title="Retour au tableau de bord Signal+">
        <span class="brand-badge">
          <svg class="brand-mark" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" fill="#FFFFFF"/>
          </svg>
        </span>
        <span class="brand-word">Signal<span class="brand-plus">+</span></span>
      </a>
      <span class="admin-env-badge">
        <span class="admin-env-dot"></span>
        Administration
      </span>
    </div>

    <nav class="admin-nav" aria-label="Navigation administration">
      <a href="admin_dashboard.php" class="admin-nav-item <?= $pageActive === 'dashboard' ? 'is-active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/></svg>
        Signalements
      </a>
      <a href="admin_statistiques.php" class="admin-nav-item <?= $pageActive === 'statistiques' ? 'is-active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M18 20V10M12 20V4M6 20v-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        Statistiques
      </a>
      <?php if ($estSuperAdmin): ?>
        <a href="admin_comptes.php" class="admin-nav-item <?= $pageActive === 'comptes' ? 'is-active' : '' ?>">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="1.7"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
          Comptes
        </a>
      <?php endif; ?>
    </nav>

    <div class="admin-user-block">
      <div class="admin-user-meta">
        <span class="admin-user-name"><?= htmlspecialchars($adminNom) ?></span>
        <span class="badge badge-role badge-role-<?= htmlspecialchars($adminRole) ?>">
          <?= $estSuperAdmin ? '★ Super Admin' : 'Admin' ?>
        </span>
      </div>
      <a href="admin_logout.php" class="admin-logout-btn" title="Fermer la session">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span class="admin-logout-text">Déconnexion</span>
      </a>
    </div>
  </div>
</header>
