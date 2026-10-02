// =========================================================
// Signal+ — script_formulaire.js
// =========================================================

// ---------- Sortie rapide ----------
// Remplace l'historique pour qu'un retour arrière ne ramène pas sur le formulaire,
// puis redirige vers une page neutre.
function sortieRapide() {
    window.location.replace('https://www.google.com');
}

const quickExitBtn = document.getElementById('quickExitBtn');
if (quickExitBtn) {
    quickExitBtn.addEventListener('click', sortieRapide);
}

// Raccourci clavier : touche Échap, sauf si l'utilisateur est en train d'écrire
// une description (évite une sortie accidentelle pendant la frappe).
document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    const actif = document.activeElement;
    const estEnTrainDEcrire = actif && (actif.tagName === 'TEXTAREA' || actif.tagName === 'INPUT');
    if (!estEnTrainDEcrire) sortieRapide();
});

// ---------- Alerte inline (remplace les alert() et toasts) ----------
const formAlert = document.getElementById('formAlert');

function afficherAlerte(message, type) {
    if (!formAlert) return;
    formAlert.textContent = message;
    formAlert.className = 'form-alert ' + (type || 'error');
    formAlert.style.display = 'block';
    formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function masquerAlerte() {
    if (formAlert) formAlert.style.display = 'none';
}

// ---------- Sélection des éléments ----------
const formulaire = document.getElementById('reportForm');
const submitBtn = document.getElementById('submitBtn');
const submitBtnText = document.getElementById('submitBtnText');
const libelleEnvoiDefaut = submitBtnText ? submitBtnText.textContent : '';

const selectViolence = document.getElementById('violence');
const groupeAutre = document.getElementById('groupeAutreViolence');
const selectLieu = document.getElementById('lieu');

// ---------- Bascule Écrire / Parler ----------
const modeTextBtn = document.getElementById('modeTextBtn');
const modeAudioBtn = document.getElementById('modeAudioBtn');
const textPanel = document.getElementById('textPanel');
const audioPanel = document.getElementById('audioPanel');
const champFaits = document.getElementById('faits');

let modeActif = 'text';

function activerMode(mode) {
    modeActif = mode;
    const estTexte = mode === 'text';

    modeTextBtn.classList.toggle('is-active', estTexte);
    modeAudioBtn.classList.toggle('is-active', !estTexte);
    modeTextBtn.setAttribute('aria-selected', estTexte);
    modeAudioBtn.setAttribute('aria-selected', !estTexte);
    textPanel.hidden = !estTexte;
    audioPanel.hidden = estTexte;
    mettreAJourProgression();
}

if (modeTextBtn && modeAudioBtn) {
    modeTextBtn.addEventListener('click', function () { activerMode('text'); });
    modeAudioBtn.addEventListener('click', function () { activerMode('audio'); });
}

// ---------- Champ conditionnel "Autre" ----------
if (selectViolence && groupeAutre) {
    selectViolence.addEventListener('change', function () {
        groupeAutre.style.display = selectViolence.value === 'autre' ? 'block' : 'none';
        mettreAJourProgression();
    });
}

// ---------- Enregistreur vocal ----------
const recordBtn = document.getElementById('recordBtn');
const recordStatus = document.getElementById('recordStatus');
const recordTimer = document.getElementById('recordTimer');
const recordPlayback = document.getElementById('recordPlayback');
const recordedAudioEl = document.getElementById('recordedAudio');
const reRecordBtn = document.getElementById('reRecordBtn');

const DUREE_MAX_SECONDES = 180; // 3 minutes maximum par témoignage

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
        recordStatus.textContent = "L'enregistrement audio n'est pas pris en charge sur cet appareil. Utilisez plutôt la description écrite.";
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
                recordedAudioEl.src = URL.createObjectURL(audioBlobTemoignage);
                recordPlayback.hidden = false;
                stream.getTracks().forEach(function (t) { t.stop(); });
                mettreAJourProgression();
            });

            mediaRecorder.start();
            secondesEcoulees = 0;
            recordTimer.hidden = false;
            recordTimer.textContent = formaterChrono(0);
            recordStatus.textContent = 'Enregistrement en cours... appuyez à nouveau pour arrêter';
            recordStatus.classList.add('is-recording');
            recordBtn.classList.add('is-recording');
            recordBtn.setAttribute('aria-label', "Arrêter l'enregistrement");
            recordPlayback.hidden = true;

            chronoInterval = setInterval(function () {
                secondesEcoulees += 1;
                recordTimer.textContent = formaterChrono(secondesEcoulees);
                if (secondesEcoulees >= DUREE_MAX_SECONDES) {
                    arreterEnregistrement();
                }
            }, 1000);
        })
        .catch(function () {
            recordStatus.textContent = "Le microphone n'est pas accessible. Vérifiez les autorisations ou utilisez la description écrite.";
        });
}

function arreterEnregistrement() {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        mediaRecorder.stop();
    }
    clearInterval(chronoInterval);
    recordStatus.textContent = "Témoignage enregistré. Vous pouvez l'écouter ou recommencer.";
    recordStatus.classList.remove('is-recording');
    recordBtn.classList.remove('is-recording');
    recordBtn.setAttribute('aria-label', "Démarrer l'enregistrement de mon témoignage");
    mettreAJourProgression();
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
        recordPlayback.hidden = true;
        recordTimer.hidden = true;
        recordStatus.textContent = 'Appuyez sur le micro pour enregistrer votre témoignage (jusqu\'à 3 min)';
        mettreAJourProgression();
    });
}

// ---------- Indicateur de progression ----------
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

// ---------- Soumission du formulaire ----------
if (formulaire) {
    formulaire.addEventListener('submit', function (event) {
        event.preventDefault();
        masquerAlerte();

        const description = champFaits ? champFaits.value : '';

        if (modeActif === 'text') {
            if (description.trim().length < 10) {
                afficherAlerte('Merci de donner un peu plus de détails (au moins 10 caractères), ou basculez sur « Enregistrer ma voix ».', 'error');
                return;
            }
        } else if (!audioBlobTemoignage) {
            afficherAlerte('Merci d\'enregistrer votre témoignage avant d\'envoyer, ou basculez sur « Écrire mon témoignage ».', 'error');
            return;
        }

        if (!selectViolence || !selectViolence.value) {
            afficherAlerte('Merci de préciser la nature des faits constatés.', 'error');
            return;
        }
        if (!selectLieu || !selectLieu.value) {
            afficherAlerte('Merci de préciser le cadre de l\'incident.', 'error');
            return;
        }

        const formData = new FormData(formulaire);

        if (modeActif === 'audio') {
            formData.set('faits', '');
            const extension = (audioBlobTemoignage.type.split('/')[1] || 'webm').split(';')[0];
            formData.append('temoignage_audio', audioBlobTemoignage, 'temoignage.' + extension);
        }

        submitBtn.disabled = true;
        submitBtnText.textContent = 'Envoi en cours...';

        fetch('traitement.php', { method: 'POST', body: formData })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (data.status === 'success') {
                    afficherAlerte('Votre signalement a bien été transmis, de façon anonyme. Merci pour votre démarche.', 'success');
                    submitBtnText.textContent = 'Signalement transmis';

                    setTimeout(function () {
                        formulaire.reset();
                        if (groupeAutre) groupeAutre.style.display = 'none';
                        audioBlobTemoignage = null;
                        recordPlayback.hidden = true;
                        recordTimer.hidden = true;
                        activerMode('text');
                        submitBtn.disabled = false;
                        submitBtnText.textContent = libelleEnvoiDefaut;
                        mettreAJourProgression();
                    }, 3500);
                } else {
                    submitBtn.disabled = false;
                    submitBtnText.textContent = libelleEnvoiDefaut;
                    afficherAlerte(data.message || 'Une erreur est survenue.', 'error');
                }
            })
            .catch(function () {
                submitBtn.disabled = false;
                submitBtnText.textContent = libelleEnvoiDefaut;
                afficherAlerte('Une erreur est survenue lors de l\'envoi. Veuillez réessayer.', 'error');
            });
    });
}

// Initialise la progression au chargement
mettreAJourProgression();