// ==========================================================================
// Signal+ — Script Client (Interaction, Vocal, Formulaire, Navigation Mobile)
// ==========================================================================

// 0. BOUTON QUITTER VITE (SÉCURITÉ IMMÉDIATE)
function quitterVite() {
    window.location.replace('https://www.google.fr');
}

document.querySelectorAll('#quickExitBtn, .btn-quick-exit').forEach(function(btn) {
    btn.addEventListener('click', quitterVite);
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        quitterVite();
    }
});

// 1. MENU NAVIGATION MOBILE
const mobileNavToggle = document.getElementById('mobileNavToggle');
const mobileNavDrawer = document.getElementById('mobileNavDrawer');
if (mobileNavToggle && mobileNavDrawer) {
    mobileNavToggle.addEventListener('click', function() {
        const estOuvert = mobileNavDrawer.classList.toggle('is-open');
        mobileNavDrawer.hidden = !estOuvert;
        mobileNavToggle.setAttribute('aria-expanded', estOuvert);
    });

    mobileNavDrawer.querySelectorAll('.mobile-nav-link').forEach(function(link) {
        link.addEventListener('click', function() {
            mobileNavDrawer.classList.remove('is-open');
            mobileNavDrawer.hidden = true;
            mobileNavToggle.setAttribute('aria-expanded', 'false');
        });
    });
}

// 2. TOASTS DE NOTIFICATION
function afficherToast(message, type) {
    let conteneur = document.getElementById('toastContainer');
    if (!conteneur) {
        conteneur = document.createElement('div');
        conteneur.id = 'toastContainer';
        conteneur.className = 'toast-container';
        conteneur.setAttribute('aria-live', 'polite');
        document.body.appendChild(conteneur);
    }

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + (type || 'info');
    toast.setAttribute('role', 'status');
    toast.textContent = message;
    conteneur.appendChild(toast);

    requestAnimationFrame(function () { toast.classList.add('is-visible'); });

    setTimeout(function () {
        toast.classList.remove('is-visible');
        setTimeout(function () { toast.remove(); }, 300);
    }, 5000);
}

// 3. SÉLECTION DES ÉLÉMENTS FORMULAIRE
const formulaire = document.getElementById('reportForm');
const boutonEnvoi = formulaire ? formulaire.querySelector('button[type="submit"]') : null;
const selectViolence = document.getElementById('violence');
const groupeAutre = document.getElementById('groupeAutreViolence');

const libelleEnvoiDefaut = boutonEnvoi ? boutonEnvoi.innerHTML : '';

// --- Bascule Écrire / Parler ---
const modeTextBtn = document.getElementById('modeTextBtn');
const modeAudioBtn = document.getElementById('modeAudioBtn');
const textPanel = document.getElementById('textPanel');
const audioPanel = document.getElementById('audioPanel');
const champFaits = document.getElementById('faits');

let modeActif = 'text';

function activerMode(mode) {
    modeActif = mode;
    const estTexte = mode === 'text';

    if (modeTextBtn && modeAudioBtn) {
        modeTextBtn.classList.toggle('active', estTexte);
        modeAudioBtn.classList.toggle('active', !estTexte);
        modeTextBtn.classList.toggle('is-active', estTexte);
        modeAudioBtn.classList.toggle('is-active', !estTexte);
        modeTextBtn.setAttribute('aria-selected', estTexte);
        modeAudioBtn.setAttribute('aria-selected', !estTexte);
    }
    if (textPanel) textPanel.hidden = !estTexte;
    if (audioPanel) audioPanel.hidden = estTexte;
}

if (modeTextBtn && modeAudioBtn) {
    modeTextBtn.addEventListener('click', function () { activerMode('text'); });
    modeAudioBtn.addEventListener('click', function () { activerMode('audio'); });
}

// --- Enregistreur vocal (témoignage à l'oral) ---
const recordBtn = document.getElementById('recordBtn');
const recordStatus = document.getElementById('recordStatus');
const recordTimer = document.getElementById('recordTimer');
const recordPlayback = document.getElementById('recordPlayback');
const recordedAudioEl = document.getElementById('recordedAudio');
const reRecordBtn = document.getElementById('reRecordBtn');

const DUREE_MAX_SECONDES = 180; // 3 minutes maximum

let mediaRecorder = null;
let audioChunks = [];
let audioBlobTemoignage = null;
let chronoInterval = null;
let secondesEcoulees = 0;

function formaterChrono(s) {
    const m = Math.floor(s / 60).toString().padStart(2, '0');
    const sec = (s % 60).toString().padStart(2, '0');
    return m + ':' + sec;
}

function demarrerEnregistrement() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        if (recordStatus) recordStatus.textContent = "L'enregistrement audio n'est pas pris en charge sur cet appareil. Utilisez la description écrite.";
        return;
    }

    navigator.mediaDevices.getUserMedia({ audio: true })
        .then(function (stream) {
            const typesSupportes = ['audio/webm', 'audio/ogg', 'audio/mp4'];
            const mimeType = typesSupportes.find(function (t) {
                return window.MediaRecorder && MediaRecorder.isTypeSupported(t);
            }) || '';

            mediaRecorder = mimeType ? new MediaRecorder(stream, { mimeType: mimeType }) : new MediaRecorder(stream);
            audioChunks = [];

            mediaRecorder.addEventListener('dataavailable', function (e) {
                if (e.data.size > 0) audioChunks.push(e.data);
            });

            mediaRecorder.addEventListener('stop', function () {
                audioBlobTemoignage = new Blob(audioChunks, { type: mediaRecorder.mimeType || 'audio/webm' });
                if (recordedAudioEl) recordedAudioEl.src = URL.createObjectURL(audioBlobTemoignage);
                if (recordPlayback) recordPlayback.hidden = false;
                stream.getTracks().forEach(function (t) { t.stop(); });
                if (typeof mettreAJourProgression === 'function') mettreAJourProgression();
            });

            mediaRecorder.start();
            secondesEcoulees = 0;
            if (recordTimer) {
                recordTimer.hidden = false;
                recordTimer.textContent = formaterChrono(0);
            }
            if (recordStatus) {
                recordStatus.textContent = 'Enregistrement en cours... appuyez à nouveau pour arrêter';
                recordStatus.classList.add('is-recording');
            }
            if (recordBtn) {
                recordBtn.classList.add('is-recording');
                recordBtn.setAttribute('aria-label', "Arrêter l'enregistrement");
            }
            if (recordPlayback) recordPlayback.hidden = true;

            chronoInterval = setInterval(function () {
                secondesEcoulees += 1;
                if (recordTimer) recordTimer.textContent = formaterChrono(secondesEcoulees);
                if (secondesEcoulees >= DUREE_MAX_SECONDES) {
                    arreterEnregistrement();
                }
            }, 1000);
        })
        .catch(function () {
            if (recordStatus) recordStatus.textContent = "Le microphone n'est pas accessible. Vérifiez les autorisations de votre navigateur ou utilisez la description écrite.";
        });
}

function arreterEnregistrement() {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
    }
    clearInterval(chronoInterval);
    if (recordStatus) {
        recordStatus.textContent = 'Témoignage enregistré. Vous pouvez l\'écouter ou recommencer.';
        recordStatus.classList.remove('is-recording');
    }
    if (recordBtn) {
        recordBtn.classList.remove('is-recording');
        recordBtn.setAttribute('aria-label', "Démarrer l'enregistrement de mon témoignage");
    }
    if (typeof mettreAJourProgression === 'function') mettreAJourProgression();
}

if (recordBtn) {
    recordBtn.addEventListener('click', function () {
        const enCours = mediaRecorder && mediaRecorder.state === 'recording';
        if (enCours) {
            arreterEnregistrement();
        } else {
            demarrerEnregistrement();
        }
    });
}

if (reRecordBtn) {
    reRecordBtn.addEventListener('click', function () {
        audioBlobTemoignage = null;
        if (recordPlayback) recordPlayback.hidden = true;
        if (recordTimer) recordTimer.hidden = true;
        if (recordStatus) recordStatus.textContent = 'Appuyez sur le micro pour enregistrer votre témoignage';
        if (typeof mettreAJourProgression === 'function') mettreAJourProgression();
    });
}

// 4. CHAMP CONDITIONNEL "AUTRE"
if (selectViolence && groupeAutre) {
    selectViolence.addEventListener('change', function () {
        groupeAutre.style.display = selectViolence.value === 'autre' ? 'block' : 'none';
    });
}

// 5. INDICATEUR DE PROGRESSION DU FORMULAIRE
const selectLieu = document.getElementById('lieu');
const progressFill = document.getElementById('progressFill');
const progressLabel = document.getElementById('progressLabel');
const progressTracker = document.getElementById('formProgress');

function mettreAJourProgression() {
    if (!progressFill || !progressLabel) return;

    let etapesCompletees = 0;
    if (selectViolence && selectViolence.value) etapesCompletees++;
    if (selectLieu && selectLieu.value) etapesCompletees++;

    const descriptionRemplie = modeActif === 'text'
        ? (champFaits && champFaits.value.trim().length >= 10)
        : !!audioBlobTemoignage;
    if (descriptionRemplie) etapesCompletees++;

    const pourcentage = (etapesCompletees / 3) * 100;
    progressFill.style.width = pourcentage + '%';
    progressLabel.textContent = etapesCompletees + ' sur 3 étapes indispensables complétées';
    if (progressTracker) progressTracker.setAttribute('aria-valuenow', etapesCompletees);
    progressFill.classList.toggle('is-complete', etapesCompletees === 3);
}

if (selectViolence) selectViolence.addEventListener('change', mettreAJourProgression);
if (selectLieu) selectLieu.addEventListener('change', mettreAJourProgression);
if (champFaits) champFaits.addEventListener('input', mettreAJourProgression);
if (modeTextBtn) modeTextBtn.addEventListener('click', mettreAJourProgression);
if (modeAudioBtn) modeAudioBtn.addEventListener('click', mettreAJourProgression);

// 6. SOUMISSION DU FORMULAIRE VIA FETCH (AJAX)
if (formulaire && boutonEnvoi) {
    formulaire.addEventListener('submit', function (event) {
        event.preventDefault();

        const description = champFaits ? champFaits.value : '';

        if (modeActif === 'text') {
            if (description.trim().length < 10) {
                afficherToast('Veuillez préciser un peu plus les faits (au moins 10 caractères), ou basculez sur "Enregistrer ma voix".', 'error');
                return;
            }
        } else {
            if (!audioBlobTemoignage) {
                afficherToast('Veuillez enregistrer votre témoignage vocal avant d\'envoyer, ou basculez sur "Écrire".', 'error');
                return;
            }
        }

        const formData = new FormData(formulaire);

        if (modeActif === 'audio') {
            formData.set('faits', '');
            const extension = (audioBlobTemoignage.type.split('/')[1] || 'webm').split(';')[0];
            formData.append('temoignage_audio', audioBlobTemoignage, 'temoignage.' + extension);
        }

        boutonEnvoi.disabled = true;
        boutonEnvoi.textContent = 'Transmission anonyme en cours...';

        fetch('traitement.php', {
            method: 'POST',
            body: formData
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (data.status === 'success') {
                    boutonEnvoi.textContent = '✓ Signalement transmis avec succès';
                    boutonEnvoi.style.background = 'var(--success)';
                    afficherToast('Votre signalement a bien été transmis en toute confidentialité.', 'success');

                    setTimeout(function () {
                        formulaire.reset();
                        audioBlobTemoignage = null;
                        if (recordPlayback) recordPlayback.hidden = true;
                        if (recordTimer) recordTimer.hidden = true;
                        if (recordStatus) {
                            recordStatus.textContent = 'Appuyez sur le micro pour enregistrer votre témoignage (jusqu\'à 3 min)';
                            recordStatus.classList.remove('is-recording');
                        }
                        if (recordBtn) recordBtn.classList.remove('is-recording');
                        if (groupeAutre) groupeAutre.style.display = 'none';
                        boutonEnvoi.disabled = false;
                        boutonEnvoi.innerHTML = libelleEnvoiDefaut;
                        boutonEnvoi.style.background = '';
                        activerMode('text');
                        mettreAJourProgression();
                    }, 3500);
                } else {
                    boutonEnvoi.disabled = false;
                    boutonEnvoi.innerHTML = libelleEnvoiDefaut;
                    afficherToast('Erreur : ' + data.message, 'error');
                }
            })
            .catch(function (error) {
                console.error('Erreur :', error);
                boutonEnvoi.disabled = false;
                boutonEnvoi.innerHTML = libelleEnvoiDefaut;
                afficherToast('Une erreur est survenue lors de l\'envoi. Veuillez réessayer.', 'error');
            });
    });
}
