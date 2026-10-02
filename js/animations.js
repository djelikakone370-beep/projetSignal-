/**
 * SIGNAL+ — animations.js
 * Interactions et transitions, partagées par index.php et formulaire.php.
 *
 * Ce fichier n'envoie AUCUNE donnée, ne stocke rien (ni cookie, ni
 * localStorage) et n'utilise aucune librairie externe : l'anonymat
 * du site reste intact. Il ne remplace pas les scripts existants,
 * il vient seulement « par-dessus » pour ajouter des retours visuels.
 *
 * Sommaire :
 * 1. En-tête : ombre au défilement
 * 2. Navigation : lien de la section affichée
 * 3. Apparition des blocs au défilement
 * 4. Bouton « retour en haut »
 * 5. Transition douce entre les pages du site
 * 6. Formulaire : retours de validation, compteur, envoi
 */

(function () {
  'use strict';

  // Si la personne a demandé « moins d'animations » dans son système,
  // on garde les retours utiles (couleurs, messages) mais rien ne bouge.
  var reduireAnimations = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------------------
     1. En-tête : ombre quand on fait défiler la page
     ------------------------------------------------------------------ */
  var header = document.querySelector('.site-header');
  var backToTop = null; // créé plus bas

  function surDefilement() {
    var y = window.scrollY || window.pageYOffset;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (backToTop) backToTop.classList.toggle('is-visible', y > 600);
  }

  /* ------------------------------------------------------------------
     2. Navigation : met en valeur le lien de la section à l'écran
     ------------------------------------------------------------------ */
  var liensNav = Array.prototype.slice.call(
    document.querySelectorAll('.main-nav a[href^="#"]')
  );

  if (liensNav.length && 'IntersectionObserver' in window) {
    var sections = liensNav
      .map(function (lien) { return document.querySelector(lien.getAttribute('href')); })
      .filter(Boolean);

    var observateurNav = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (entree) {
        if (!entree.isIntersecting) return;
        var id = '#' + entree.target.id;
        liensNav.forEach(function (lien) {
          var actif = lien.getAttribute('href') === id;
          lien.classList.toggle('is-active', actif);
          if (actif) lien.setAttribute('aria-current', 'true');
          else lien.removeAttribute('aria-current');
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });

    sections.forEach(function (section) { observateurNav.observe(section); });
  }

  /* ------------------------------------------------------------------
     3. Apparition des blocs au défilement
     Chaque groupe = des éléments qui apparaissent en cascade.
     ------------------------------------------------------------------ */
  var groupesReveal = [
    ['.section-head-center'],
    ['.section-head'],
    ['.engagement-card', 120],
    ['.step-card', 140],
    ['.emergency-head'],
    ['.emergency-call-card', 90],
    ['.final-cta-text'],
    ['.final-cta .btn-cta-main'],
    ['.form-page .emergency-section']
  ];

  if (!reduireAnimations && 'IntersectionObserver' in window) {
    var observateurReveal = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (entree) {
        if (!entree.isIntersecting) return;
        var el = entree.target;
        el.classList.add('is-visible');
        observateurReveal.unobserve(el);

        // Une fois l'apparition terminée, on retire nos classes pour que
        // l'élément retrouve ses effets de survol d'origine.
        var delai = parseInt(el.style.getPropertyValue('--reveal-delay'), 10) || 0;
        setTimeout(function () {
          el.classList.remove('reveal', 'is-visible');
          el.style.removeProperty('--reveal-delay');
        }, delai + 1000);
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    groupesReveal.forEach(function (groupe) {
      var elements = document.querySelectorAll(groupe[0]);
      var pas = groupe[1] || 0;
      Array.prototype.forEach.call(elements, function (el, index) {
        el.classList.add('reveal');
        if (pas) el.style.setProperty('--reveal-delay', (index * pas) + 'ms');
        observateurReveal.observe(el);
      });
    });
  }

  /* ------------------------------------------------------------------
     4. Bouton « retour en haut » (pages assez longues uniquement)
     ------------------------------------------------------------------ */
  if (document.documentElement.scrollHeight > window.innerHeight * 2) {
    backToTop = document.createElement('button');
    backToTop.type = 'button';
    backToTop.className = 'back-to-top';
    backToTop.setAttribute('aria-label', 'Revenir en haut de la page');
    backToTop.innerHTML =
      '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
      '<path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2.2" ' +
      'stroke-linecap="round" stroke-linejoin="round"/></svg>';
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduireAnimations ? 'auto' : 'smooth' });
      // Replace le focus clavier en haut de page (lien d'évitement)
      var skip = document.querySelector('.skip-link');
      if (skip) skip.focus({ preventScroll: true });
    });
    document.body.appendChild(backToTop);
  }

  window.addEventListener('scroll', surDefilement, { passive: true });
  surDefilement();

  /* ------------------------------------------------------------------
     5. Transition douce entre les pages du site
     Uniquement pour les liens internes vers une autre page (.php).
     Le bouton « Quitter » n'est jamais retardé.
     ------------------------------------------------------------------ */
  if (!reduireAnimations) {
    document.addEventListener('click', function (event) {
      var lien = event.target.closest && event.target.closest('a[href]');
      if (!lien) return;
      if (event.defaultPrevented || event.button !== 0) return;
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      if (lien.target && lien.target !== '_self') return;
      if (lien.hasAttribute('download')) return;

      var url;
      try { url = new URL(lien.href, window.location.href); } catch (e) { return; }
      if (url.origin !== window.location.origin) return;           // site externe, tel:, mailto:
      if (url.pathname === window.location.pathname) return;       // simple ancre (#...)

      event.preventDefault();
      document.body.classList.add('is-leaving');
      setTimeout(function () { window.location.href = url.href; }, 170);
    });

    // Si on revient avec le bouton « Précédent », on réaffiche la page.
    window.addEventListener('pageshow', function () {
      document.body.classList.remove('is-leaving');
    });
  }

  /* ------------------------------------------------------------------
     6. Formulaire : retours de validation, compteur, envoi
     (s'exécute seulement sur formulaire.php)
     ------------------------------------------------------------------ */
  var form = document.getElementById('reportForm');
  if (!form) return;

  var champFaits = document.getElementById('faits');
  var selectViolence = document.getElementById('violence');
  var selectLieu = document.getElementById('lieu');
  var groupeDescription = form.querySelector('.description-group');
  var recordPlayback = document.getElementById('recordPlayback');
  var submitBtn = document.getElementById('submitBtn');
  var submitBtnText = document.getElementById('submitBtnText');
  var formAlert = document.getElementById('formAlert');
  var progressLabel = document.getElementById('progressLabel');
  var progressFill = document.getElementById('progressFill');
  var progressTracker = document.getElementById('formProgress');

  var MIN_CARACTERES = 10; // même règle que script_formulaire.js

  var ICONE_CHECK =
    '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
    '<path d="M5 12.5l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="3" ' +
    'stroke-linecap="round" stroke-linejoin="round"/></svg>';

  // Prépare un groupe de champ : coche verte + message d'erreur lié au champ
  function preparerGroupe(groupe, champ, messageErreur) {
    if (!groupe) return;
    var coche = document.createElement('span');
    coche.className = 'field-check';
    coche.setAttribute('aria-hidden', 'true');
    coche.innerHTML = ICONE_CHECK;
    groupe.appendChild(coche);

    var erreur = document.createElement('p');
    erreur.className = 'field-error';
    erreur.id = (champ ? champ.id : 'description') + 'Erreur';
    erreur.textContent = messageErreur;
    groupe.appendChild(erreur);

    if (champ) {
      var decrit = champ.getAttribute('aria-describedby');
      champ.setAttribute('aria-describedby', (decrit ? decrit + ' ' : '') + erreur.id);
    }
  }

  preparerGroupe(selectViolence && selectViolence.closest('.form-group'), selectViolence,
    'Choisissez la nature des faits.');
  preparerGroupe(selectLieu && selectLieu.closest('.form-group'), selectLieu,
    "Choisissez le cadre de l'incident.");
  preparerGroupe(groupeDescription, champFaits,
    'Décrivez les faits (au moins ' + MIN_CARACTERES + ' caractères) ou enregistrez votre voix.');

  // Compteur de caractères sous la zone de texte
  var compteur = null;
  if (champFaits) {
    compteur = document.createElement('p');
    compteur.className = 'char-counter';
    compteur.id = 'faitsCompteur';
    champFaits.insertAdjacentElement('afterend', compteur);
    var decrit = champFaits.getAttribute('aria-describedby');
    champFaits.setAttribute('aria-describedby', (decrit ? decrit + ' ' : '') + compteur.id);
  }

  function majCompteur() {
    if (!compteur || !champFaits) return;
    var n = champFaits.value.trim().length;
    var ok = n >= MIN_CARACTERES;
    compteur.classList.toggle('is-ok', ok);
    compteur.innerHTML = '';
    var gauche = document.createElement('span');
    gauche.textContent = ok
      ? 'Merci, votre récit peut être transmis.'
      : 'Encore ' + (MIN_CARACTERES - n) + ' caractère' + (MIN_CARACTERES - n > 1 ? 's' : '') + ' minimum';
    var droite = document.createElement('span');
    droite.textContent = n + ' caractère' + (n > 1 ? 's' : '');
    compteur.appendChild(gauche);
    compteur.appendChild(droite);
  }

  // Mode actif (texte ou voix) : variable déclarée par script_formulaire.js
  function modeEstAudio() {
    var bouton = document.getElementById('modeAudioBtn');
    return !!(bouton && bouton.classList.contains('is-active'));
  }

  function descriptionValide() {
    if (modeEstAudio()) {
      return !!(recordPlayback && !recordPlayback.hidden);
    }
    return !!(champFaits && champFaits.value.trim().length >= MIN_CARACTERES);
  }

  // Met un groupe dans l'état valide / à compléter / neutre
  function etat(groupe, valide, montrerErreur) {
    if (!groupe) return;
    groupe.classList.toggle('is-valid', valide);
    groupe.classList.toggle('is-invalid', !valide && !!montrerErreur);
    var champ = groupe.querySelector('select, textarea');
    if (champ) {
      if (!valide && montrerErreur) champ.setAttribute('aria-invalid', 'true');
      else champ.removeAttribute('aria-invalid');
    }
  }

  function secouer(groupe) {
    if (!groupe || reduireAnimations) return;
    groupe.classList.remove('anim-shake');
    void groupe.offsetWidth; // relance l'animation
    groupe.classList.add('anim-shake');
  }

  // Validation « en direct » : on ne montre l'erreur qu'après une
  // première tentative d'envoi, pour ne pas brusquer la personne.
  var tentativeEnvoi = false;

  function verifierTout(montrerErreurs) {
    var gV = selectViolence && selectViolence.closest('.form-group');
    var gL = selectLieu && selectLieu.closest('.form-group');
    etat(gV, !!(selectViolence && selectViolence.value), montrerErreurs);
    etat(gL, !!(selectLieu && selectLieu.value), montrerErreurs);
    etat(groupeDescription, descriptionValide(), montrerErreurs);
  }

  [selectViolence, selectLieu].forEach(function (champ) {
    if (champ) champ.addEventListener('change', function () { verifierTout(tentativeEnvoi); });
  });

  if (champFaits) {
    champFaits.addEventListener('input', function () {
      majCompteur();
      verifierTout(tentativeEnvoi);
    });
  }

  // Changement Écrire / Voix, ou fin d'enregistrement : on revérifie
  ['modeTextBtn', 'modeAudioBtn', 'recordBtn', 'reRecordBtn'].forEach(function (id) {
    var b = document.getElementById(id);
    if (b) b.addEventListener('click', function () {
      setTimeout(function () { verifierTout(tentativeEnvoi); }, 50);
    });
  });
  if (recordPlayback && 'MutationObserver' in window) {
    new MutationObserver(function () { verifierTout(tentativeEnvoi); })
      .observe(recordPlayback, { attributes: true, attributeFilter: ['hidden'] });
  }

  // À l'envoi : on signale les champs manquants (le script existant
  // garde la main sur l'envoi réel vers traitement.php).
  form.addEventListener('submit', function () {
    tentativeEnvoi = true;
    verifierTout(true);
    var invalides = form.querySelectorAll('.form-group.is-invalid');
    Array.prototype.forEach.call(invalides, secouer);
    if (invalides.length) {
      var champ = invalides[0].querySelector('select, textarea:not([hidden])');
      if (champ && champ.offsetParent !== null) champ.focus({ preventScroll: true });
    }
  }, true);

  // Après l'envoi réussi, le script existant vide le formulaire : on remet
  // les états visuels à zéro en même temps.
  form.addEventListener('reset', function () {
    tentativeEnvoi = false;
    setTimeout(function () {
      Array.prototype.forEach.call(form.querySelectorAll('.form-group'), function (g) {
        g.classList.remove('is-valid', 'is-invalid', 'anim-shake');
      });
      majCompteur();
    }, 0);
  });

  /* --- Message d'alerte : animation à chaque nouvel affichage --- */
  if (formAlert && 'MutationObserver' in window) {
    var dernierTexte = '';
    new MutationObserver(function () {
      var visible = formAlert.style.display !== 'none';
      if (!visible) { dernierTexte = ''; return; }
      if (formAlert.textContent === dernierTexte && formAlert.classList.contains('anim-enter')) return;
      dernierTexte = formAlert.textContent;
      formAlert.classList.remove('anim-enter');
      void formAlert.offsetWidth;
      formAlert.classList.add('anim-enter');
    }).observe(formAlert, { attributes: true, childList: true, attributeFilter: ['style', 'class'] });
  }

  /* --- Bouton d'envoi : chargement puis confirmation --- */
  if (submitBtn && submitBtnText) {
    var spinner = document.createElement('span');
    spinner.className = 'btn-spinner';
    spinner.setAttribute('aria-hidden', 'true');
    spinner.innerHTML =
      '<svg viewBox="0 0 24 24" fill="none" width="18" height="18">' +
      '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.3" stroke-width="3"/>' +
      '<path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>';

    var check = document.createElement('span');
    check.className = 'btn-check';
    check.setAttribute('aria-hidden', 'true');
    check.innerHTML =
      '<svg viewBox="0 0 24 24" fill="none" width="18" height="18">' +
      '<path d="M5 12.5l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.6" ' +
      'stroke-linecap="round" stroke-linejoin="round"/></svg>';

    submitBtn.insertBefore(spinner, submitBtnText);
    submitBtn.insertBefore(check, submitBtnText);

    if ('MutationObserver' in window) {
      new MutationObserver(function () {
        var texte = submitBtnText.textContent.toLowerCase();
        submitBtn.classList.toggle('is-loading', texte.indexOf('envoi en cours') !== -1);
        submitBtn.classList.toggle('is-success', texte.indexOf('transmis') !== -1);
        submitBtn.setAttribute('aria-busy', texte.indexOf('envoi en cours') !== -1 ? 'true' : 'false');
      }).observe(submitBtnText, { childList: true, characterData: true, subtree: true });
    }
  }

  /* --- Barre de progression : petit rebond du texte + halo à 3/3 --- */
  if (progressLabel && 'MutationObserver' in window) {
    var texteProgression = progressLabel.textContent;
    new MutationObserver(function () {
      if (progressLabel.textContent === texteProgression) return;
      texteProgression = progressLabel.textContent;
      progressLabel.classList.remove('anim-bump');
      void progressLabel.offsetWidth;
      progressLabel.classList.add('anim-bump');
    }).observe(progressLabel, { childList: true, characterData: true, subtree: true });
  }

  if (progressFill && progressTracker && 'MutationObserver' in window) {
    var etaitComplet = progressFill.classList.contains('is-complete');
    new MutationObserver(function () {
      var complet = progressFill.classList.contains('is-complete');
      if (complet && !etaitComplet) {
        progressTracker.classList.remove('just-completed');
        void progressTracker.offsetWidth;
        progressTracker.classList.add('just-completed');
      }
      etaitComplet = complet;
    }).observe(progressFill, { attributes: true, attributeFilter: ['class'] });
  }

  majCompteur();
})();
