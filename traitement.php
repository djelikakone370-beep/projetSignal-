<?php
// Empêche PHP d'afficher du HTML brut en cas d'erreur
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

$host     = 'localhost';
$dbname   = 'plateforme_signalement';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erreur de connexion à la base de données.'
    ]);
    exit;
}

/**
 * Normalise un texte pour faciliter la recherche de mots-clés (minuscules sans accents).
 */
function normaliserTexte(string $texte): string {
    $texte = mb_strtolower($texte, 'UTF-8');
    $remplacements = [
        '/[éèêë]/' => 'e',
        '/[àâä]/'  => 'a',
        '/[îï]/'   => 'i',
        '/[ôö]/'   => 'o',
        '/[ùûü]/'  => 'u',
        '/[ç]/'    => 'c',
    ];
    return preg_replace(array_keys($remplacements), array_values($remplacements), $texte);
}

/**
 * Détection automatique de l'urgence par mots-clés dans les signalements écrits.
 * Retourne un tableau ['urgence' => 'faible'|'moyenne'|'elevee', 'urgence_auto' => 0|1]
 */
function detecterUrgenceAuto(?string $faits, string $typeViolence = '', ?string $autrePrecision = ''): array {
    $contenu = trim(($faits ?? '') . ' ' . ($autrePrecision ?? ''));
    if ($contenu === '') {
        return ['urgence' => 'faible', 'urgence_auto' => 0];
    }

    $propre = normaliserTexte($contenu);

    // Mots-clés / expressions déclenchant une urgence ÉLEVÉE
    // (danger vital, violences physiques graves, armes, viol, pensées suicidaires, séquestration)
    $motsEleves = [
        'tuer', 'mort', 'peur pour ma vie', 'danger de mort', 'menace de mort', 'menaces de mort',
        'arme', 'couteau', 'fusil', 'pistolet', 'revolver', 'lame', 'poignard',
        'viol', 'viole', 'violer', 'violee', 'agression sexuelle', 'attouchement force',
        'agression physique', 'coups', 'frappe', 'tabasse', 'battu', 'sang', 'etrangle', 'etouff', 'asphyxi',
        'sequestre', 'enferme', 'otage', 'kidnap',
        'suicide', 'suicidaire', 'en finir', 'mettre fin a mes jours',
        'danger immediat', 'urgence vitale', 'secours', 'hopital', 'urgences', 'samu', 'pompier', 'fracture'
    ];

    foreach ($motsEleves as $mot) {
        $motPropre = normaliserTexte($mot);
        if (str_contains($propre, $motPropre)) {
            return ['urgence' => 'elevee', 'urgence_auto' => 1];
        }
    }

    // Mots-clés / expressions déclenchant une urgence MOYENNE
    // (harcèlement répété, chantage, intimidation, cyberharcèlement, filature/stalking)
    $motsMoyens = [
        'harcelement', 'harcele', 'harceler', 'tous les jours', 'repete', 'quotidien', 'acharnement',
        'menace', 'menacer', 'intimide', 'intimidation', 'chantage', 'racket',
        'traque', 'filature', 'suivi', 'me suit', 'espionne', 'stalking', 'rode',
        'attouchement', 'exhibition', 'frotteur', 'mains baladeuses',
        'cyberharcelement', 'photos intimes', 'revenge porn', 'diffamation', 'rumeur', 'humiliation',
        'insultes repetees', 'injures', 'crachat', 'pousse', 'bouscule', 'agressif',
        'pression', 'angoisse', 'isole', 'exclusion'
    ];

    foreach ($motsMoyens as $mot) {
        $motPropre = normaliserTexte($mot);
        if (str_contains($propre, $motPropre)) {
            return ['urgence' => 'moyenne', 'urgence_auto' => 1];
        }
    }

    return ['urgence' => 'faible', 'urgence_auto' => 0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_violence   = isset($_POST['type_violence']) ? trim($_POST['type_violence']) : '';
    $autre_precision = isset($_POST['autre_precision']) ? trim($_POST['autre_precision']) : '';
    $lieu            = isset($_POST['lieu']) ? trim($_POST['lieu']) : '';
    $date_incident   = isset($_POST['date_incident']) ? trim($_POST['date_incident']) : '';
    $faits           = isset($_POST['faits']) ? trim($_POST['faits']) : '';

    // Vérification des champs obligatoires (type de violence, lieu, + une description : écrite ou audio)
    $aUnFichierAudio = isset($_FILES['temoignage_audio']) && $_FILES['temoignage_audio']['error'] === UPLOAD_ERR_OK;
    $audioBase64Post = !empty($_POST['temoignage_audio']) ? $_POST['temoignage_audio'] : (!empty($_POST['audio_base64']) ? $_POST['audio_base64'] : null);
    $aUnTemoignageAudio = $aUnFichierAudio || (!empty($audioBase64Post) && preg_match('#^data:(audio|video)/#i', $audioBase64Post));

    if (empty($type_violence) || empty($lieu) || (empty($faits) && !$aUnTemoignageAudio)) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Veuillez remplir tous les champs obligatoires (description écrite ou témoignage audio).'
        ]);
        exit;
    }

    // Traitement du témoignage audio, si fourni (fichier multipart ou fallback base64)
    $cheminAudio = null;
    $typesAutorises = [
        'audio/webm'  => 'webm',
        'video/webm'  => 'webm',
        'audio/ogg'   => 'ogg',
        'video/ogg'   => 'ogg',
        'audio/mp4'   => 'm4a',
        'video/mp4'   => 'mp4',
        'audio/mpeg'  => 'mp3',
        'audio/wav'   => 'wav',
        'audio/x-wav' => 'wav',
    ];

    $dossierUploads = __DIR__ . '/temoignages_audio';
    if (!is_dir($dossierUploads)) {
        mkdir($dossierUploads, 0750, true);
    }

    if ($aUnFichierAudio) {
        $fichier = $_FILES['temoignage_audio'];
        $tailleMaxOctets = 15 * 1024 * 1024; // 15 Mo

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $typeReel = $finfo->file($fichier['tmp_name']);

        if ($fichier['size'] > $tailleMaxOctets) {
            echo json_encode(['status' => 'error', 'message' => 'Le témoignage audio est trop volumineux (15 Mo maximum).']);
            exit;
        }

        if (!isset($typesAutorises[$typeReel])) {
            echo json_encode(['status' => 'error', 'message' => "Format audio non reconnu ({$typeReel}). Merci de réessayer l'enregistrement."]);
            exit;
        }

        // Nom de fichier aléatoire : aucune information sur l'auteur du signalement n'y figure
        $nomFichier = bin2hex(random_bytes(16)) . '.' . $typesAutorises[$typeReel];
        $cheminComplet = $dossierUploads . '/' . $nomFichier;

        if (!move_uploaded_file($fichier['tmp_name'], $cheminComplet)) {
            echo json_encode(['status' => 'error', 'message' => "Erreur lors de l'enregistrement du témoignage audio."]);
            exit;
        }

        $cheminAudio = 'temoignages_audio/' . $nomFichier;
    } elseif (!empty($audioBase64Post) && preg_match('#^data:(audio/[a-zA-Z0-9.-]+|video/[a-zA-Z0-9.-]+);base64,#i', $audioBase64Post, $matches)) {
        // Fallback encodage base64
        $typeMime = strtolower($matches[1]);
        $donneesBrutes = substr($audioBase64Post, strpos($audioBase64Post, ',') + 1);
        $donneesDecodees = base64_decode($donneesBrutes);

        if ($donneesDecodees !== false && strlen($donneesDecodees) <= 15 * 1024 * 1024) {
            $ext = isset($typesAutorises[$typeMime]) ? $typesAutorises[$typeMime] : 'webm';
            $nomFichier = bin2hex(random_bytes(16)) . '.' . $ext;
            $cheminComplet = $dossierUploads . '/' . $nomFichier;
            if (file_put_contents($cheminComplet, $donneesDecodees) !== false) {
                $cheminAudio = 'temoignages_audio/' . $nomFichier;
            }
        }
    }

    // Validation de la date (facultative mais doit être cohérente si fournie)
    $dateIncident = null;
    if (!empty($date_incident)) {
        $d = DateTime::createFromFormat('Y-m-d', $date_incident);
        $dateIncident = ($d && $d->format('Y-m-d') === $date_incident) ? $date_incident : null;
    }

    // Détection automatique du niveau d'urgence pour les signalements écrits
    $detection = detecterUrgenceAuto($faits, $type_violence, $autre_precision);
    $urgence     = $detection['urgence'];
    $urgenceAuto = $detection['urgence_auto'];

    try {
        $sql = "INSERT INTO signalement_anonym (type_violence, autre_precision, lieu, date_incident, faits, temoignage_audio, urgence, urgence_auto)
                VALUES (:type_violence, :autre_precision, :lieu, :date_incident, :faits, :temoignage_audio, :urgence, :urgence_auto)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':type_violence'    => htmlspecialchars($type_violence),
            ':autre_precision'  => ($type_violence === 'autre') ? htmlspecialchars($autre_precision) : null,
            ':lieu'             => htmlspecialchars($lieu),
            ':date_incident'    => $dateIncident,
            ':faits'            => $faits !== '' ? htmlspecialchars($faits) : null,
            ':temoignage_audio' => $cheminAudio,
            ':urgence'          => $urgence,
            ':urgence_auto'     => $urgenceAuto
        ]);

        echo json_encode([
            'status'  => 'success',
            'message' => 'Signalement enregistré avec succès.'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Une erreur est survenue lors de l\'enregistrement. Merci de réessayer.'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Méthode non autorisée.'
    ]);
}
