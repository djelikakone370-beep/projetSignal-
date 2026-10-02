<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Déposer un signalement — Signal+</title>
<meta name="description" content="Formulaire sécurisé de signalement anonyme. Type d'incident, lieu, date et témoignage écrit ou vocal. Aucune trace personnelle conservée.">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%231B4B43'/%3E%3C/svg%3E">

<meta property="og:type" content="website">
<meta property="og:site_name" content="Signal+">
<meta property="og:title" content="Déposer un signalement — Signal+">
<meta property="og:description" content="Espace de recueil confidentiel et anonyme pour les faits de harcèlement, de discrimination et de violence.">
<meta name="theme-color" content="#1B4B43">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600;700&display=swap">

<link rel="stylesheet" href="../signal/css/style.formulaire.css">
<!-- Animations & transitions (fichier séparé, facile à retirer) -->
<link rel="stylesheet" href="css/animations.css">
</head>
<body class="form-page">

<a href="#contenu-principal" class="skip-link">Aller au contenu principal</a>

<!-- BARRE DE SORTIE RAPIDE (compacte) -->
<aside class="quick-exit-bar" aria-label="Sortie d'urgence">
  <div class="wrap">
    <span class="quick-exit-info">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="2"/></svg>
      <span class="quick-exit-full">En cas de danger, quittez cette page immédiatement</span>
      <span class="quick-exit-short">En cas de danger</span>
    </span>
    <button type="button" class="btn-quick-exit" id="quickExitBtn" title="Touche Échap" aria-label="Quitter rapidement ce site">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
      Quitter
    </button>
  </div>
</aside>

<!-- EN-TÊTE -->
<header class="site-header">
  <div class="wrap">
    <a href="index.php" class="brand" aria-label="Signal+ Accueil">
      <span class="brand-icon">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" fill="currentColor"/>
        </svg>
      </span>
      <span class="brand-meta">
        <span class="brand-name">Signal<span>+</span></span>
        <span class="brand-tag">Écoute &amp; signalement</span>
      </span>
    </a>

    <a href="index.php" class="btn-header-admin">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span>Accueil</span>
    </a>
  </div>
</header>

<main id="contenu-principal">
  <div class="wrap form-shell">

    <header class="form-header">
      <h1>Déposer un signalement anonyme</h1>
      <p class="subtitle">Décrivez la situation en toute liberté. Aucune information d'identification — ni nom, ni e-mail, ni adresse IP — n'est enregistrée.</p>
    </header>

    <div class="progress-tracker" role="progressbar" aria-valuemin="0" aria-valuemax="3" aria-valuenow="0" id="formProgress">
      <div class="progress-track">
        <div class="progress-fill" id="progressFill"></div>
      </div>
      <p class="progress-label" id="progressLabel">0 sur 3 étapes indispensables complétées</p>
    </div>

    <div class="security-banner">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke="currentColor" stroke-width="1.8"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <span>Aucun compte n'est créé, aucune notification visible n'est envoyée, et votre connexion n'est pas tracée.</span>
    </div>

    <form id="reportForm" class="report-form" action="traitement.php" method="POST" enctype="multipart/form-data" novalidate>

      <div id="formAlert" class="form-alert" role="alert" style="display: none;"></div>

      <div class="form-row">
        <div class="form-group">
          <label for="violence">Nature des faits <span class="required-mark" aria-hidden="true">*</span></label>
          <select name="type_violence" id="violence" required>
            <option value="" disabled selected>Sélectionnez une catégorie</option>
            <option value="harcelement">Harcèlement (moral, scolaire, sexuel, en ligne)</option>
            <option value="discrimination">Discrimination (origine, genre, handicap...)</option>
            <option value="physique">Violences physiques ou agression</option>
            <option value="autre">Autre situation préoccupante</option>
          </select>
        </div>

        <div class="form-group">
          <label for="lieu">Cadre de l'incident <span class="required-mark" aria-hidden="true">*</span></label>
          <select name="lieu" id="lieu" required>
            <option value="" disabled selected>Sélectionnez un cadre</option>
            <option value="ecole">École / université / campus</option>
            <option value="travail">Lieu de travail ou de stage</option>
            <option value="ligne">En ligne / réseaux sociaux</option>
            <option value="autre">Autre lieu</option>
          </select>
        </div>
      </div>

      <div class="form-group" id="groupeAutreViolence" style="display: none;">
        <label for="autreViolencePrecision">Précisez la nature de l'incident</label>
        <input type="text" id="autreViolencePrecision" name="autre_precision" placeholder="Ex. : chantage, intimidation, menace...">
      </div>

      <div class="form-group">
        <label for="date">Date de l'incident <span class="hint">(facultatif)</span></label>
        <input type="date" id="date" name="date_incident">
      </div>

      <hr class="form-divider">

      <div class="form-group description-group">
        <label id="descriptionLabel">Récit des faits <span class="required-mark" aria-hidden="true">*</span></label>

        <div class="mode-tabs" role="tablist" aria-labelledby="descriptionLabel">
          <button type="button" class="mode-btn is-active" id="modeTextBtn" data-mode="text" role="tab" aria-selected="true" aria-controls="textPanel">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 20l1-4.5L15.5 5 19 8.5 8.5 19 4 20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
            Écrire
          </button>
          <button type="button" class="mode-btn" id="modeAudioBtn" data-mode="audio" role="tab" aria-selected="false" aria-controls="audioPanel">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="9" y="3" width="6" height="11" rx="3" stroke="currentColor" stroke-width="1.8"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            Enregistrer ma voix
          </button>
        </div>

        <div class="mode-panel" id="textPanel" role="tabpanel">
          <textarea name="faits" id="faits" rows="6" placeholder="Décrivez les faits : que s'est-il passé, à quelle fréquence, dans quelles circonstances..."></textarea>
        </div>

        <div class="mode-panel" id="audioPanel" role="tabpanel" hidden>
          <div class="voice-recorder" id="voiceRecorder">
            <button type="button" class="record-btn" id="recordBtn" aria-label="Démarrer l'enregistrement de mon témoignage">
              <svg id="recordIcon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="9" y="3" width="6" height="11" rx="3" stroke="currentColor" stroke-width="1.8"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
            <p class="record-status" id="recordStatus">Appuyez sur le micro pour enregistrer (jusqu'à 3 min)</p>
            <p class="record-timer" id="recordTimer" hidden>00:00</p>

            <div class="record-playback" id="recordPlayback" hidden>
              <audio id="recordedAudio" controls></audio>
              <button type="button" class="btn btn-ghost" id="reRecordBtn">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M17 4v4h-4M7 20v-4h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Recommencer
              </button>
            </div>

            <p class="record-hint">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" stroke="currentColor" stroke-width="1.6"/></svg>
              Votre enregistrement reste anonyme, comme le reste du formulaire.
            </p>
          </div>
        </div>
      </div>

      <hr class="form-divider">

      <button type="submit" id="submitBtn" class="btn btn-primary btn-block">
        <span id="submitBtnText">Transmettre mon signalement anonymement</span>
      </button>
      <p class="form-footnote">En transmettant ce formulaire, vous confirmez que les faits rapportés sont, à votre connaissance, sincères et exacts.</p>
    </form>

    <section class="emergency-section">
      <span class="emergency-tag">Danger immédiat</span>
      <div class="emergency-head">
        <h3>Besoin d'un secours sans délai ?</h3>
        <p>Si vous êtes en danger physique immédiat, ne passez pas par ce formulaire : appelez directement.</p>
      </div>
      <div class="emergency-grid">
        <a href="tel:78089522" class="emergency-call-card">
          <span class="emergency-icon-ring">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </span>
          <span>
            <strong class="emergency-num">78 08 95 22</strong>
            <span class="emergency-desc">Violences Femmes Info (24h/24)</span>
          </span>
        </a>
        <a href="tel:66789809" class="emergency-call-card">
          <span class="emergency-icon-ring">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </span>
          <span>
            <strong class="emergency-num">66 78 98 09</strong>
            <span class="emergency-desc">Permanence juridique</span>
          </span>
        </a>
      </div>
    </section>

  </div>
</main>

<footer class="site-footer">
  <div class="wrap">
    <p>&copy; 2026 Signal+ — Plateforme de signalement anonyme.</p>
    <nav class="footer-nav">
      <a href="index.php#fonctionnement">Comment ça marche</a>
      <a href="admin_login.php">Espace équipe</a>
    </nav>
  </div>
</footer>

<script src="js/script_formulaire.js"></script>
<script src="js/animations.js"></script>
</body>
</html>