-- =========================================================
-- Signal+ — Ajouts pour la partie administrateur
-- À exécuter APRÈS database.sql et ajout_colonne (1).sql
-- =========================================================

USE plateforme_signalement;

-- ---------------------------------------------------------
-- 1. Table des administrateurs
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS administrateurs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,     -- stocké avec password_hash()
  role ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin',
  date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  derniere_connexion DATETIME DEFAULT NULL,
  tentatives_echouees TINYINT UNSIGNED NOT NULL DEFAULT 0,
  bloque_jusqu_a DATETIME DEFAULT NULL,
  actif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 2. Ajout des colonnes statut / urgence / suivi sur signalement_anonym
-- ---------------------------------------------------------
ALTER TABLE signalement_anonym
  ADD COLUMN statut ENUM('nouveau', 'en_cours', 'resolu') NOT NULL DEFAULT 'nouveau' AFTER temoignage_audio,
  ADD COLUMN urgence ENUM('faible', 'moyenne', 'elevee') NOT NULL DEFAULT 'faible' AFTER statut,
  ADD COLUMN urgence_auto TINYINT(1) NOT NULL DEFAULT 0 AFTER urgence,
  ADD COLUMN urgence_ajustee_par INT UNSIGNED DEFAULT NULL AFTER urgence_auto,
  ADD COLUMN traite_par INT UNSIGNED DEFAULT NULL AFTER urgence_ajustee_par,
  ADD COLUMN date_resolution DATETIME DEFAULT NULL AFTER traite_par,
  ADD CONSTRAINT fk_urgence_ajustee_par FOREIGN KEY (urgence_ajustee_par) REFERENCES administrateurs(id) ON DELETE SET NULL,
  ADD CONSTRAINT fk_traite_par FOREIGN KEY (traite_par) REFERENCES administrateurs(id) ON DELETE SET NULL;

-- ---------------------------------------------------------
-- 3. Table de log des actions admin (traçabilité)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS logs_admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  signalement_id INT UNSIGNED DEFAULT NULL,
  action VARCHAR(255) NOT NULL,           -- ex : "connexion", "changement statut", "ajustement urgence"
  date_action TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (admin_id) REFERENCES administrateurs(id) ON DELETE CASCADE,
  FOREIGN KEY (signalement_id) REFERENCES signalement_anonym(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index utiles pour trier/filtrer rapidement le tableau de bord
CREATE INDEX idx_urgence ON signalement_anonym(urgence);
CREATE INDEX idx_statut ON signalement_anonym(statut);
CREATE INDEX idx_created_at ON signalement_anonym(created_at);

-- ---------------------------------------------------------
-- 4. Compte admin de test à créer manuellement
-- ---------------------------------------------------------
-- Génère un hash avec : php -r "echo password_hash('ton_mot_de_passe', PASSWORD_DEFAULT);"
-- puis :
-- INSERT INTO administrateurs (nom, email, mot_de_passe, role)
-- VALUES ('Ton Nom', 'admin@example.com', 'COLLE_LE_HASH_ICI', 'super_admin');

