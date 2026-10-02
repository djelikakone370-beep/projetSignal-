<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signal+ — Plateforme Institutionnelle de Signalement Anonyme</title>
<meta name="description" content="Plateforme sécurisée et confidentielle de signalement du harcèlement, des discriminations et des violences. Anonymat absolu garanti dès la conception.">

<!-- Favicon SVG -->
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z' fill='%230284C7'/%3E%3C/svg%3E">

<meta property="og:type" content="website">
<meta property="og:site_name" content="Signal+">
<meta property="og:title" content="Signal+ — Plateforme de signalement anonyme">
<meta property="og:description" content="Signalez en toute sécurité, sans jamais révéler qui vous êtes. 100 % anonyme et sans traçage.">
<meta name="theme-color" content="#0F172A">

<!-- Polices Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap">

<link rel="stylesheet" href="style.css">
<!-- Animations & transitions (fichier séparé, facile à retirer) -->
<link rel="stylesheet" href="css/animations.css">
</head>
<body>

<!-- ==========================================================================
     SPRITE D'ICÔNES
     Toutes les icônes réutilisées à plusieurs endroits de la page sont
     définies une seule fois ici, puis appelées via <use href="#id">.
     Cela évite de dupliquer le même code SVG (parfois 6 fois) dans le HTML.
     ========================================================================== -->
<svg xmlns="http://www.w3.org/2000/svg" class="sprite-defs" aria-hidden="true" focusable="false" style="position:absolute; width:0; height:0; overflow:hidden;">
  <symbol id="icon-shield" viewBox="0 0 24 24">
    <path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
  </symbol>
  <symbol id="icon-shield-alt" viewBox="0 0 24 24">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </symbol>
  <symbol id="icon-shield-alert" viewBox="0 0 24 24">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M12 8v5M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </symbol>
  <symbol id="icon-phone" viewBox="0 0 24 24">
    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </symbol>
  <symbol id="icon-briefcase" viewBox="0 0 24 24">
    <rect x="3" y="11" width="18" height="11" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
    <path d="M7 11V7a5 5 0 0 1 10 0v4" fill="none" stroke="currentColor" stroke-width="2"/>
  </symbol>
  <symbol id="icon-mic" viewBox="0 0 24 24">
    <rect x="9" y="3" width="6" height="11" rx="3" fill="none" stroke="currentColor" stroke-width="2"/>
    <path d="M5 10a7 7 0 0 0 14 0M12 17v4M8 21h8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </symbol>
  <symbol id="icon-check-circle" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/>
    <path d="M8 12l2.5 2.5L16 9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </symbol>
  <symbol id="icon-progress-check" viewBox="0 0 24 24">
    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    <path d="M22 4L12 14.01l-3-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  </symbol>
  <symbol id="icon-checkmark" viewBox="0 0 24 24">
    <polyline points="20 6 9 17 4 12" fill="none" stroke="currentColor" stroke-width="2"/>
  </symbol>
  <symbol id="icon-clock" viewBox="0 0 24 24">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/>
    <polyline points="12 6 12 12 16 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
  </symbol>
  <symbol id="icon-lock" viewBox="0 0 24 24">
    <rect x="3" y="11" width="18" height="11" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
    <path d="M7 11V7a5 5 0 0 1 10 0v4" fill="none" stroke="currentColor" stroke-width="2"/>
  </symbol>
</svg>

<a href="#contenu-principal" class="skip-link">Aller au contenu principal</a>

<!-- BARRE DE SÉCURITÉ / SORTIE RAPIDE -->
<aside class="quick-exit-bar" aria-label="Sortie d'urgence du site">
  <div class="wrap">
    <div class="quick-exit-info">
      <svg class="icon" aria-hidden="true"><use href="#icon-shield-alt"></use></svg>
      <span class="quick-exit-full">En cas de danger immédiat, vous pouvez quitter cette page en 1 clic.</span>
      <span class="quick-exit-short">En cas de danger :</span>
    </div>
    <button type="button" class="btn-quick-exit" id="quickExitBtn" aria-label="Quitter rapidement ce site vers Google">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      Quitter vite
    </button>
  </div>
</aside>

<!-- EN-TÊTE PRINCIPAL -->
<header class="site-header">
  <div class="wrap">
    <!-- Marque / Logo -->
    <a href="index.php" class="brand" aria-label="Signal+ Accueil">
      <div class="brand-icon">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M12 2L4 5v6c0 5 3.4 8.7 8 10 4.6-1.3 8-5 8-10V5l-8-3Z" fill="currentColor"/>
          <path d="M12 8v8M8 12h8" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="brand-meta">
        <span class="brand-name">Signal<span>+</span></span>
      </div>
    </a>

    <!-- Navigation Bureau -->
    <nav class="main-nav" aria-label="Navigation principale">
      <a href="#fonctionnement" class="nav-link">Comment ça marche</a>
      <a href="#garanties" class="nav-link">Nos garanties</a>
      <a href="#urgences" class="nav-link">Numéros d'urgence</a>
    </nav>

    <!-- Actions En-tête -->
    <div class="header-actions">
      <div class="header-pill-status">
        <span class="status-green-dot"></span>
        <span>Espace 100 % anonyme et chiffré</span>
      </div>

      <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Ouvrir le menu de navigation" aria-expanded="false" aria-controls="mobileNavDrawer">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>

  <!-- Tiroir Mobile -->
  <div class="mobile-nav-drawer" id="mobileNavDrawer" hidden>
    <a href="#fonctionnement" class="nav-link mobile-nav-link">Comment ça marche</a>
    <a href="#garanties" class="nav-link mobile-nav-link">Nos garanties de confidentialité</a>
    <a href="#urgences" class="nav-link mobile-nav-link">Numéros d'urgence</a>
    <a href="admin_login.php" class="nav-link mobile-nav-link">Espace référents &amp; administration</a>
    <a href="formulaire.php" class="btn btn-primary btn-block" style="margin-top: 0.5rem;">
      Faire un signalement anonyme
    </a>
  </div>
</header>

<main id="contenu-principal">

  <!-- ========================================================================
       SECTION HERO : SANCTUAIRE D'ÉCOUTE & DE SIGNALEMENT
       ======================================================================== -->
  <section class="hero-clean">
    <div class="wrap">
      <div class="hero-clean-grid">
        <!-- Colonne gauche -->
        <div class="hero-clean-content">
          <div class="hero-sanctuary-tag">
            <span class="tag-bullet">&bull;</span>
            SANCTUAIRE D'ÉCOUTE &amp; DE SIGNALEMENT
          </div>

          <h1 class="hero-clean-title">
            Briser le silence ne <br>
            devrait jamais vous <br>
            <span class="text-gradient-danger">mettre en danger</span><span class="hero-period">.</span>
          </h1>

          <p class="hero-clean-desc">
            <strong>Signal+</strong> vous permet de transmettre un fait de harcèlement, de discrimination ou de violence en totale sécurité. <strong>Aucun nom, aucun email, aucune adresse IP</strong> n'est enregistrée.
          </p>

          <div class="hero-clean-actions">
            <a href="formulaire.php" class="btn-signal-primary">
              <svg class="icon" aria-hidden="true"><use href="#icon-shield"></use></svg>
              <span>Faire un signalement anonyme</span>
            </a>

            <a href="#fonctionnement" class="btn-signal-secondary">
              <span>Comment ça fonctionne ?</span>
            </a>
          </div>
        </div>

        <!-- Colonne droite (Bouclier Cyber Card) -->
        <div class="hero-shield-card">
          <div class="shield-image-box">
            <img src="img/cyber-shield.jpg" alt="Bouclier de protection Signal+" class="shield-img" width="1024" height="571">
          </div>
          <div class="shield-dock-bar">
            <div class="dock-icon-wrap">
              <svg class="icon" aria-hidden="true"><use href="#icon-shield"></use></svg>
            </div>
            <div class="dock-text">
              <div class="dock-title">Bouclier de protection actif</div>
              <div class="dock-subtitle">Chiffrement 256-bit &bull; Zéro traceur IP</div>
            </div>
            <div class="dock-live-pill">
              <span class="live-pulse-dot"></span>
              <span>EN DIRECT</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       SECTION 1 : NOS ENGAGEMENTS FONDAMENTAUX (3 CARTES VISUELLES)
       ======================================================================== -->
  <section class="section section-engagements" id="garanties">
    <div class="wrap">
      <div class="section-head-center">
        <span class="section-tag-center">NOS ENGAGEMENTS FONDAMENTAUX</span>
        <h2 class="section-title-center">
          Une plateforme conçue pour<br>
          protéger la victime avant tout
        </h2>
        <p class="section-desc-center">
          Trop souvent, la peur des représailles ou la lourdeur des procédures réduit au silence. Signal+ inverse la dynamique en garantissant un anonymat inviolable.
        </p>
      </div>

      <div class="engagements-cards-grid">
        <!-- Carte 1 : Confidentialité 100% -->
        <div class="engagement-card">
          <div class="engagement-img-wrap">
            <img src="img/cyber-padlock.jpg" alt="Anonymat réel, certifié dès la conception" class="engagement-img" width="1024" height="764" loading="lazy">
            <span class="engagement-badge">CONFIDENTIALITÉ 100%</span>
          </div>
          <div class="engagement-body">
            <h3>Anonymat réel, certifié dès la conception</h3>
            <p>Notre système ne stocke aucune métadonnée d'identification. Ni vos adresses IP, ni votre navigateur ne sont pistés. Votre parole vous appartient sans risque d'exposition.</p>
          </div>
        </div>

        <!-- Carte 2 : Texte ou Voix -->
        <div class="engagement-card">
          <div class="engagement-img-wrap">
            <img src="img/voice-recording.jpg" alt="Exprimez-vous comme vous le souhaitez" class="engagement-img" width="1200" height="896" loading="lazy">
            <span class="engagement-badge">TEXTE OU VOIX</span>
          </div>
          <div class="engagement-body">
            <h3>Exprimez-vous comme vous le souhaitez</h3>
            <p>Parce qu'il est parfois plus facile de parler que d'écrire, Signal+ intègre un enregistreur audio sécurisé directement dans le navigateur, sans installer d'application.</p>
          </div>
        </div>

        <!-- Carte 3 : Prise en charge -->
        <div class="engagement-card">
          <div class="engagement-img-wrap">
            <img src="img/support-care.jpg" alt="Une action concrète et bienveillante" class="engagement-img" width="1200" height="896" loading="lazy">
            <span class="engagement-badge">PRISE EN CHARGE</span>
          </div>
          <div class="engagement-body">
            <h3>Une action concrète et bienveillante</h3>
            <p>Chaque dossier est analysé par des référents formés. Les situations d'urgence sont automatiquement priorisées pour déclencher les mesures de protection nécessaires.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       SECTION 2 : COMMENT ÇA FONCTIONNE (3 ÉTAPES)
       ======================================================================== -->
  <section class="section section-alt" id="fonctionnement">
    <div class="wrap">
      <div class="section-head">
        <span class="section-tag">Processus Transparent</span>
        <h2>Comment se déroule un signalement ?</h2>
        <p>Un cheminement simple et rassurant en 3 étapes, sans formalité superflue ni création de compte.</p>
      </div>

      <div class="steps-grid">
        <div class="step-card">
          <div class="step-top">
            <span class="step-number">01</span>
            <div class="step-icon-wrap">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke="currentColor" stroke-width="2"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="2"/></svg>
            </div>
          </div>
          <h3>Vous décrivez l'incident</h3>
          <p>Indiquez la catégorie (harcèlement, discrimination, violence physique), le cadre et la période. Détaillez les faits par texte ou au micro à votre rythme.</p>
        </div>

        <div class="step-card">
          <div class="step-top">
            <span class="step-number">02</span>
            <div class="step-icon-wrap">
              <svg class="icon" aria-hidden="true"><use href="#icon-briefcase"></use></svg>
            </div>
          </div>
          <h3>Transmission anonyme</h3>
          <p>Le système enregistre les informations sans jamais associer votre adresse IP ou vos données personnelles. La transmission est sécurisée de bout en bout.</p>
        </div>

        <div class="step-card">
          <div class="step-top">
            <span class="step-number">03</span>
            <div class="step-icon-wrap">
              <svg class="icon" aria-hidden="true"><use href="#icon-progress-check"></use></svg>
            </div>
          </div>
          <h3>Évaluation &amp; Mesures</h3>
          <p>L'équipe habilitée étudie le dossier, qualifie la gravité de la situation et active les dispositifs de protection et de résolution adaptés.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       SECTION 3 : LIGNES D'URGENCE & ASSISTANCE DIRECTE
       ======================================================================== -->
  <section class="section" id="urgences">
    <div class="wrap">
      <div class="emergency-section">
        <div class="emergency-head">
          <div class="emergency-tag">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Assistance Immédiate
          </div>
          <h3>Vous êtes en danger ou avez besoin d'aide sans délai ?</h3>
          <p>Signal+ est un service de recueil asynchrone. Si vous ou une personne proche vivez une situation d'urgence vitale ou un péril imminent, contactez directement ces services officiels gratuits et anonymes :</p>
        </div>

        <div class="emergency-grid">
          <a href="tel:78089522" class="emergency-call-card">
            <div class="emergency-icon-ring">
              <svg class="icon" aria-hidden="true"><use href="#icon-phone"></use></svg>
            </div>
            <div>
              <strong class="emergency-num">78 08 95 22</strong>
              <span class="emergency-desc">Violence Femmes Info — 24h/24, 7j/7</span>
            </div>
          </a>

          <a href="tel:66789809" class="emergency-call-card">
            <div class="emergency-icon-ring">
              <svg class="icon" aria-hidden="true"><use href="#icon-phone"></use></svg>
            </div>
            <div>
              <strong class="emergency-num">66 78 98 09</strong>
              <span class="emergency-desc">Permanence Juridique &amp; Conseil Avocat</span>
            </div>
          </a>

          <a href="tel:114" class="emergency-call-card">
            <div class="emergency-icon-ring">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </div>
            <div>
              <strong class="emergency-num">114 (SMS)</strong>
              <span class="emergency-desc">Numéro d'urgence sourds &amp; malentendants</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       SECTION 4 : BANDEAU D'APPEL À L'ACTION
       ======================================================================== -->
  <section class="final-cta">
    <div class="wrap">
      <div class="final-cta-text">
        <h2>Prêt(e) à faire entendre votre voix ?</h2>
        <p>Votre témoignage aide à protéger d'autres personnes et à mettre fin aux comportements inacceptables.</p>
      </div>
      <div>
        <a href="formulaire.php" class="btn btn-cta-main">
          Commencer un signalement
        </a>
      </div>
    </div>
  </section>

</main>

<!-- ==========================================================================
     FOOTER INSTITUTIONNEL
     ========================================================================== -->
<footer class="site-footer">
  <div class="wrap">
    <p>&copy; 2026 Signal+ — Plateforme citoyenne et institutionnelle de signalement anonyme.</p>
    <nav class="footer-nav" aria-label="Liens de pied de page">
      <a href="#garanties">Garanties &amp; Anonymat</a>
      <a href="#fonctionnement">Comment ça marche</a>
      <a href="#urgences">Urgences</a>
      <a href="admin_login.php">Espace équipe</a>
    </nav>
  </div>
</footer>

<script src="script.js"></script>
<script src="js/animations.js"></script>
</body>
</html>