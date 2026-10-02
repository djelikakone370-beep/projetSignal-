/**
 * SIGNAL+ — script.js
 * - Menu mobile (ouverture / fermeture accessible)
 * - Bouton de sortie rapide (sécurité)
 */

(function () {
  'use strict';

  /* ------------------------------------------------------------------
     Menu mobile
     ------------------------------------------------------------------ */
  const navToggle = document.getElementById('mobileNavToggle');
  const navDrawer = document.getElementById('mobileNavDrawer');

  function openDrawer() {
    navDrawer.hidden = false;
    navToggle.setAttribute('aria-expanded', 'true');
    navToggle.setAttribute('aria-label', 'Fermer le menu de navigation');
  }

  function closeDrawer() {
    navDrawer.hidden = true;
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute('aria-label', 'Ouvrir le menu de navigation');
  }

  function isDrawerOpen() {
    return !navDrawer.hidden;
  }

  if (navToggle && navDrawer) {
    navToggle.addEventListener('click', function () {
      isDrawerOpen() ? closeDrawer() : openDrawer();
    });

    // Ferme le menu quand on choisit un lien
    navDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeDrawer);
    });

    // Ferme le menu avec la touche Échap
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && isDrawerOpen()) {
        closeDrawer();
        navToggle.focus();
      }
    });

    // Ferme le menu si on clique en dehors
    document.addEventListener('click', function (event) {
      if (!isDrawerOpen()) return;
      const clickedInsideDrawer = navDrawer.contains(event.target);
      const clickedToggle = navToggle.contains(event.target);
      if (!clickedInsideDrawer && !clickedToggle) closeDrawer();
    });

    // Si on repasse en affichage bureau, on s'assure que le menu est fermé
    window.addEventListener('resize', function () {
      if (window.innerWidth > 960 && isDrawerOpen()) closeDrawer();
    });
  }

  /* ------------------------------------------------------------------
     Bouton de sortie rapide
     Objectif : quitter le site en un clic, sans laisser de trace
     facilement accessible dans l'historique de navigation.
     ------------------------------------------------------------------ */
  const quickExitBtn = document.getElementById('quickExitBtn');
  const QUICK_EXIT_URL = 'https://www.google.com';

  function quickExit() {
    // Remplace l'entrée d'historique courante plutôt que d'en ajouter une,
    // pour qu'un clic sur "Précédent" ne ramène pas sur cette page.
    window.location.replace(QUICK_EXIT_URL);
  }

  if (quickExitBtn) {
    quickExitBtn.addEventListener('click', quickExit);
  }

  // Raccourci clavier : appuyer 2 fois rapidement sur Échap déclenche
  // la sortie rapide, utile si la personne doit fermer les yeux de l'écran.
  let lastEscapeTime = 0;
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    const now = Date.now();
    if (now - lastEscapeTime < 600) quickExit();
    lastEscapeTime = now;
  });
})();