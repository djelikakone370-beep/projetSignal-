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

<link rel="stylesheet" href="css/style.css">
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
        <span class="brand-tag">Écoute &amp; Signalement</span>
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
      

      <a href="formulaire.php" class="btn-header-cta">
        <svg class="icon" aria-hidden="true"><use href="#icon-shield-alert"></use></svg>
        <span>Signaler</span>
      </a>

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
       SECTION HERO : INSTITUTIONNELLE & RASSURANTE
       ======================================================================== -->
  <section class="hero">
    <div class="wrap">
      <div class="hero-grid">
        <!-- Texte de présentation -->
        <div class="hero-content">
          <div class="hero-badge">
            <span class="badge-dot"></span>
            Dispositif de recueil confidentiel
          </div>

          <h1>
            Signalez en toute sécurité, <br>
            <span class="highlight">sans jamais révéler qui vous êtes</span>.
          </h1>

          <p class="hero-desc">
            Victime ou témoin de <strong>harcèlement, de discrimination ou de violences</strong> ? Signal+ vous offre un espace neutre et sécurisé pour libérer la parole. <strong>Aucun nom, aucun e-mail, aucune adresse IP</strong> n'est collecté ni conservé.
          </p>

          <div class="hero-ctas">
            <a href="formulaire.php" class="btn btn-primary">
              <svg class="icon" aria-hidden="true"><use href="#icon-shield-alert"></use></svg>
              Faire un signalement anonyme
            </a>
            <a href="#fonctionnement" class="btn btn-secondary">
              Comment ça fonctionne ?
            </a>
          </div>

          <div class="hero-trust-list">
            <div class="trust-check-item">
              <svg class="icon" aria-hidden="true"><use href="#icon-check-circle"></use></svg>
              100 % anonyme et sans compte
            </div>
            <div class="trust-check-item">
              <svg class="icon" aria-hidden="true"><use href="#icon-check-circle"></use></svg>
              Par écrit ou par message vocal
            </div>
            <div class="trust-check-item">
              <svg class="icon" aria-hidden="true"><use href="#icon-check-circle"></use></svg>
              Traitement par référents habilités
            </div>
          </div>
        </div>

        <!-- Carte Institutionnelle des Garanties -->
        <div class="hero-card-panel">
          <div class="hero-card-header">
            <div class="hero-card-title">
              <svg class="icon" aria-hidden="true"><use href="#icon-shield"></use></svg>
              Garanties de Confidentialité
            </div>
            <span class="status-pill">
              <span class="status-pill-dot"></span>
              Protection active
            </span>
          </div>

          <div class="guarantee-list">
            <div class="guarantee-item">
              <div class="guarantee-icon">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24M1 1l22 22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </div>
              <div class="guarantee-text">
                <strong>Anonymat inviolable dès la conception</strong>
                <p>Aucune adresse IP n'est enregistrée. Vos métadonnées sont supprimées dès la réception sur le serveur.</p>
              </div>
            </div>

            <div class="guarantee-item teal">
              <div class="guarantee-icon">
                <svg class="icon" aria-hidden="true"><use href="#icon-mic"></use></svg>
              </div>
              <div class="guarantee-text">
                <strong>Double modalité : Écrit ou Vocal</strong>
                <p>Décrivez les événements par texte ou enregistrez un témoignage audio anonymisé directement via votre navigateur.</p>
              </div>
            </div>

            <div class="guarantee-item emerald">
              <div class="guarantee-icon">
                <svg class="icon" aria-hidden="true"><use href="#icon-progress-check"></use></svg>
              </div>
              <div class="guarantee-text">
                <strong>Priorisation &amp; Prise en charge humaine</strong>
                <p>Détection algorithmique d'urgence pour sécuriser immédiatement les situations de danger imminent.</p>
              </div>
            </div>
          </div>

          <div class="hero-card-footer">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 16v-4M12 8h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <span>Conforme aux normes de protection des lanceurs d'alerte.</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       BANDEAU DE CHIFFRES CLÉS & STATS
       ======================================================================== -->
  <section class="stat-strip" aria-label="Chiffres clés du service">
    <div class="wrap">
      <div class="stat-grid">
        <div class="stat-card">
          <div class="stat-bubble">
            <svg class="icon" aria-hidden="true"><use href="#icon-shield-alt"></use></svg>
          </div>
          <div>
            <strong class="stat-metric">100 %</strong>
            <span class="stat-label">Anonymat garanti sans enregistrement d'IP</span>
          </div>
        </div>

        <div class="stat-card teal">
          <div class="stat-bubble">
            <svg class="icon" aria-hidden="true"><use href="#icon-clock"></use></svg>
          </div>
          <div>
            <strong class="stat-metric">&lt; 3 min</strong>
            <span class="stat-label">Temps moyen pour déposer un témoignage complet</span>
          </div>
        </div>

        <div class="stat-card navy">
          <div class="stat-bubble">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/><line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2"/><line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2"/><line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2"/></svg>
          </div>
          <div>
            <strong class="stat-metric">24h / 24</strong>
            <span class="stat-label">Plateforme accessible en continu, 7 jours sur 7</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Bandeau de réassurance technique -->
  <div class="reassurance-band">
    <div class="wrap">
      <div class="reassurance-items">
        <span class="reassurance-item">
          <svg class="icon" aria-hidden="true"><use href="#icon-briefcase"></use></svg>
          Chiffrement SSL/TLS haute sécurité
        </span>
        <span class="reassurance-item">
          <svg class="icon" aria-hidden="true"><use href="#icon-shield"></use></svg>
          Zéro conservation de trace IP
        </span>
        <span class="reassurance-item">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Conformité stricte aux principes RGPD
        </span>
        <span class="reassurance-item">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/></svg>
          Instruction par une cellule habilitée
        </span>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       SECTION 1 : NOS ENGAGEMENTS DE PROTECTION
       ======================================================================== -->
  <section class="section" id="garanties">
    <div class="wrap">
      <div class="section-head">
        <span class="section-tag">Engagements &amp; Déontologie</span>
        <h2>Une plateforme pensée pour protéger les personnes avant tout</h2>
        <p>Trop souvent, la peur des représailles ou la complexité administrative condamne au silence. Signal+ inverse la dynamique en assurant une protection totale dès la première seconde.</p>
      </div>

      <div class="features-grid">
        <!-- Boîte 1 -->
        <div class="feature-box">
          <div class="feature-header">
            <div class="feature-icon-box">
              <svg class="icon" aria-hidden="true"><use href="#icon-shield"></use></svg>
            </div>
            <span class="feature-badge-subtle">Protection</span>
          </div>
          <h3>Anonymat inviolable dès la conception</h3>
          <p>Notre infrastructure technique ne collecte aucun identifiant matériel, adresse IP ou cookie de suivi. Vos déclarations ne peuvent en aucun cas être reliées à votre identité civile.</p>
          <ul class="feature-points">
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Pas de nom ni d'e-mail requis</li>
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Identifiant unique aléatoire</li>
          </ul>
        </div>

        <!-- Boîte 2 -->
        <div class="feature-box teal">
          <div class="feature-header">
            <div class="feature-icon-box">
              <svg class="icon" aria-hidden="true"><use href="#icon-mic"></use></svg>
            </div>
            <span class="feature-badge-subtle">Modalités</span>
          </div>
          <h3>Liberté de témoigner : Écrit ou Voix</h3>
          <p>Parce qu'il est parfois douloureux d'écrire ou plus simple de raconter spontanément les faits, Signal+ propose un module d'enregistrement audio anonymisé directement dans la page web.</p>
          <ul class="feature-points">
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Aucun logiciel à télécharger</li>
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Stockage sécurisé et chiffré</li>
          </ul>
        </div>

        <!-- Boîte 3 -->
        <div class="feature-box success">
          <div class="feature-header">
            <div class="feature-icon-box">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2"/></svg>
            </div>
            <span class="feature-badge-subtle">Résolution</span>
          </div>
          <h3>Instruction diligente &amp; bienveillante</h3>
          <p>Chaque signalement est instruit par une équipe dédiée. Les situations critiques (danger de mort, violences physiques, menaces) sont priorisées pour déclencher les mesures d'accompagnement requises.</p>
          <ul class="feature-points">
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Détection d'urgence par mots-clés</li>
            <li><svg class="icon" aria-hidden="true"><use href="#icon-checkmark"></use></svg> Traçabilité rigoureuse et impartiale</li>
          </ul>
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

<script src="js/script.js"></script>
</body>
</html>