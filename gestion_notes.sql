-- Active: 1785149650992@@127.0.0.1@5432@gestion_rh
-- =============================================================================
-- SCRIPT SQL COMPLETE - BASE DE DONNEES (POSTGRESQL) : gestion_notes
-- Système de Gestion des Notes - Groupe Scolaire Al Amal
-- SGBD : PostgreSQL
-- Contient : 
--   1. Création des tables (DDL) selon la nouvelle modélisation UML
--   2. Insertions des données (DML)
--   3. Requêtes SELECT complexes (Calculs de moyennes, etc.)
--   4. Exemples de Transactions SQL (ACID)
-- =============================================================================

-- Nettoyage des tables existantes (Cascade pour gérer les dépendances)
DROP TABLE IF EXISTS bulletins_periodes CASCADE;
DROP TABLE IF EXISTS evaluations CASCADE;
DROP TABLE IF EXISTS inscriptions CASCADE;
DROP TABLE IF EXISTS eleves CASCADE;
DROP TABLE IF EXISTS periodes CASCADE;
DROP TABLE IF EXISTS matiere_classe CASCADE;
DROP TABLE IF EXISTS matieres CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS utilisateurs CASCADE;
DROP TABLE IF EXISTS roles CASCADE;
DROP TABLE IF EXISTS annees_scolaires CASCADE;

-- Suppression et création du type ENUM pour les évaluations selon le diagramme UML
DROP TYPE IF EXISTS type_evaluation_enum CASCADE;
CREATE TYPE type_evaluation_enum AS ENUM ('Devoir1', 'Devoir2', 'Composition');

-- =============================================================================
-- SECTION 1 : CREATION DES TABLES (STRUCTURE / DDL)
-- =============================================================================

-- 1. Table Année Scolaire (AnneScolaire dans le diagramme)
CREATE TABLE annees_scolaires (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL, -- Ex: "2025-2026"
    est_active BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table Rôle
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) UNIQUE NOT NULL -- Ex: 'ADMIN', 'ENSEIGNANT'
);

-- 3. Table Utilisateur
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL
);

-- 4. Table Classe
CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL -- Ex: "4ème B"
);

-- 5. Table Matière
CREATE TABLE matieres (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL -- Ex: "Mathématiques"
);

-- 6. Table MatiereClasse (Association Class MatiereClasse entre Classe et Matière)
CREATE TABLE matiere_classe (
    id SERIAL PRIMARY KEY,
    classe_id INT NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
    matiere_id INT NOT NULL REFERENCES matieres(id) ON DELETE CASCADE,
    coefficient FLOAT NOT NULL DEFAULT 1.0,
    CONSTRAINT unique_matiere_classe UNIQUE (classe_id, matiere_id)
);

-- 7. Table Période
CREATE TABLE periodes (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL, -- Ex: "Trimestre 2"
    annee_scolaire_id INT NOT NULL REFERENCES annees_scolaires(id) ON DELETE CASCADE
);

-- 8. Table Élève
CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

-- 9. Table Inscription (Rattachement de l'Élève à une Classe pour une Année Scolaire)
CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    eleve_id INT NOT NULL REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
    annee_scolaire_id INT NOT NULL REFERENCES annees_scolaires(id) ON DELETE CASCADE,
    date_inscription DATE DEFAULT CURRENT_DATE,
    CONSTRAINT unique_eleve_classe_annee UNIQUE (eleve_id, classe_id, annee_scolaire_id)
);

-- 10. Table Évaluation (Regroupe l'inscription, la matière-classe, la période, le type et la note)
CREATE TABLE evaluations (
    id SERIAL PRIMARY KEY,
    inscription_id INT NOT NULL REFERENCES inscriptions(id) ON DELETE CASCADE,
    matiere_classe_id INT NOT NULL REFERENCES matiere_classe(id) ON DELETE CASCADE,
    periode_id INT NOT NULL REFERENCES periodes(id) ON DELETE CASCADE,
    utilisateur_id INT REFERENCES utilisateurs(id) ON DELETE SET NULL,
    type_evaluation type_evaluation_enum NOT NULL,
    note FLOAT NOT NULL DEFAULT 0.0,
    note_max FLOAT DEFAULT 20.0,
    date_evaluation DATE DEFAULT CURRENT_DATE,
    CONSTRAINT unique_eval_inscription_matiere_periode_type UNIQUE (inscription_id, matiere_classe_id, periode_id, type_evaluation)
);

-- 11. Table Bulletin_Periode (Synthèse des moyennes par inscription et période)
CREATE TABLE bulletins_periodes (
    id SERIAL PRIMARY KEY,
    inscription_id INT NOT NULL REFERENCES inscriptions(id) ON DELETE CASCADE,
    periode_id INT NOT NULL REFERENCES periodes(id) ON DELETE CASCADE,
    moyenne_eleve FLOAT NOT NULL,
    moyenne_classe FLOAT DEFAULT NULL,
    appreciation TEXT DEFAULT NULL,
    CONSTRAINT unique_bulletin_inscription_periode UNIQUE (inscription_id, periode_id)
);


-- =============================================================================
-- SECTION 2 : INSERTIONS DE DONNEES (DML)
-- =============================================================================

-- 1. Insertions Années Scolaires
INSERT INTO annees_scolaires (id, libelle, est_active) VALUES 
(1, '2024-2025', FALSE),
(2, '2025-2026', TRUE);

-- 2. Insertions Rôles
INSERT INTO roles (id, libelle) VALUES 
(1, 'ADMIN'),
(2, 'ENSEIGNANT');

-- 3. Insertions Utilisateurs
INSERT INTO utilisateurs (id, nom, email, mot_de_passe, role_id) VALUES 
(1, 'Fatou Sall', 'fatou.sall@alamal.sn', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFwWqI0qXk3/e8fCg', 1),
(2, 'M. Diop (Maths)', 'diop@alamal.sn', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFwWqI0qXk3/e8fCg', 2),
(3, 'Mme. Ndiaye (Français)', 'ndiaye@alamal.sn', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFwWqI0qXk3/e8fCg', 2);

-- 4. Insertions Classes
INSERT INTO classes (id, nom) VALUES 
(1, '4ème B'),
(2, '4ème A'),
(3, '3ème A'),
(4, '3ème B');

-- 5. Insertions Matières
INSERT INTO matieres (id, nom) VALUES 
(1, 'Mathématiques'),
(2, 'Français'),
(3, 'Sciences physiques'),
(4, 'Histoire-Géographie');

-- 6. Insertions MatiereClasse (Matières enseignées par classe avec coefficients)
INSERT INTO matiere_classe (id, classe_id, matiere_id, coefficient) VALUES 
(1, 1, 1, 4.0), -- 4ème B - Mathématiques
(2, 1, 2, 3.0), -- 4ème B - Français
(3, 1, 3, 3.0), -- 4ème B - Sciences physiques
(4, 1, 4, 2.0); -- 4ème B - Histoire-Géographie

-- 7. Insertions Périodes
INSERT INTO periodes (id, libelle, annee_scolaire_id) VALUES 
(1, 'Trimestre 1', 2),
(2, 'Trimestre 2', 2),
(3, 'Trimestre 3', 2);

-- 8. Insertions Élèves
INSERT INTO eleves (id, matricule, nom, prenom) VALUES 
(1, 'JE-26002', 'Fall', 'Moussa'),
(2, 'JE-26003', 'Ndiaye', 'Fatou'),
(3, 'JE-26004', 'Diallo', 'Ibrahima'),
(4, 'JE-26005', 'Sow', 'Khadija'),
(5, 'JE-26006', 'Faye', 'Ousmane');

-- 9. Insertions Inscriptions (Pour l'année 2025-2026 en 4ème B)
INSERT INTO inscriptions (id, eleve_id, classe_id, annee_scolaire_id) VALUES 
(1, 1, 1, 2),
(2, 2, 1, 2),
(3, 3, 1, 2),
(4, 4, 1, 2),
(5, 5, 1, 2);

-- 10. Insertions Évaluations (Devoir1, Devoir2, Composition en Mathématiques pour le Trimestre 2)
-- Élève 1: Moussa Fall (Inscription 1)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note) VALUES 
(1, 1, 2, 1, 'Devoir1', 15.0),
(1, 1, 2, 1, 'Devoir2', 14.0),
(1, 1, 2, 1, 'Composition', 16.0);

-- Élève 2: Fatou Ndiaye (Inscription 2)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note) VALUES 
(2, 1, 2, 1, 'Devoir1', 12.0),
(2, 1, 2, 1, 'Devoir2', 13.0),
(2, 1, 2, 1, 'Composition', 12.0);

-- Élève 3: Ibrahima Diallo (Inscription 3)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note) VALUES 
(3, 1, 2, 1, 'Devoir1', 17.0),
(3, 1, 2, 1, 'Devoir2', 16.0),
(3, 1, 2, 1, 'Composition', 18.0);

-- Élève 4: Khadija Sow (Inscription 4)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note) VALUES 
(4, 1, 2, 1, 'Devoir1', 10.0),
(4, 1, 2, 1, 'Devoir2', 11.0),
(4, 1, 2, 1, 'Composition', 12.0);

-- Élève 5: Ousmane Faye (Inscription 5)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note) VALUES 
(5, 1, 2, 1, 'Devoir1', 14.0),
(5, 1, 2, 1, 'Devoir2', 15.0),
(5, 1, 2, 1, 'Composition', 15.0);

-- Synchronisation des Séquences PostgreSQL
BEGIN;
WITH sync_sequences AS (
    SELECT 'annees_scolaires' AS table_name, MAX(id) AS max_id FROM annees_scolaires
    UNION ALL SELECT 'roles', MAX(id) FROM roles
    UNION ALL SELECT 'utilisateurs', MAX(id) FROM utilisateurs
    UNION ALL SELECT 'classes', MAX(id) FROM classes
    UNION ALL SELECT 'matieres', MAX(id) FROM matieres
    UNION ALL SELECT 'matiere_classe', MAX(id) FROM matiere_classe
    UNION ALL SELECT 'periodes', MAX(id) FROM periodes
    UNION ALL SELECT 'eleves', MAX(id) FROM eleves
    UNION ALL SELECT 'inscriptions', MAX(id) FROM inscriptions
    UNION ALL SELECT 'evaluations', MAX(id) FROM evaluations
)
SELECT 
    table_name,
    setval(pg_get_serial_sequence(table_name, 'id'), COALESCE(max_id, 1)) AS nouvelle_valeur
FROM sync_sequences;
COMMIT;


-- =============================================================================
-- SECTION 3 : REQUETES SELECT (CONSULTATION & CALCULS SQL)
-- =============================================================================

-- 1. Lister les élèves inscrits dans la classe "4ème B" pour l'année scolaire active
SELECT 
    i.id AS inscription_id,
    e.id AS eleve_id,
    e.matricule, 
    e.nom, 
    e.prenom, 
    c.nom AS classe,
    a.libelle AS annee_scolaire
FROM inscriptions i
JOIN eleves e ON i.eleve_id = e.id
JOIN classes c ON i.classe_id = c.id
JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
WHERE c.nom = '4ème B' AND a.est_active = TRUE
ORDER BY e.nom, e.prenom;

-- 2. Afficher la grille de saisie des notes (Devoir1, Devoir2, Composition) par élève
SELECT 
    i.id AS inscription_id,
    e.id AS eleve_id,
    e.matricule,
    e.nom,
    e.prenom,
    mc.coefficient,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir1' THEN ev.note END), 0) AS d1,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Devoir2' THEN ev.note END), 0) AS d2,
    COALESCE(MAX(CASE WHEN ev.type_evaluation = 'Composition' THEN ev.note END), 0) AS comp
FROM inscriptions i
JOIN eleves e ON i.eleve_id = e.id
JOIN matiere_classe mc ON (mc.classe_id = i.classe_id AND mc.matiere_id = 1)
LEFT JOIN evaluations ev ON (ev.inscription_id = i.id AND ev.matiere_classe_id = mc.id AND ev.periode_id = 2)
WHERE i.classe_id = 1 AND i.annee_scolaire_id = 2
GROUP BY i.id, e.id, e.matricule, e.nom, e.prenom, mc.coefficient
ORDER BY e.nom, e.prenom;


-- =============================================================================
-- SECTION 4 : TRANSACTIONS SQL (SAISIE / UPSERT DES EVALUATIONS)
-- =============================================================================

BEGIN;

-- Saisie ou Mise à jour (UPSERT) atomique des 3 évaluations pour l'élève Moussa Fall (Inscription 1)
INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note)
VALUES (1, 1, 2, 1, 'Devoir1', 16.0)
ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation) 
DO UPDATE SET note = EXCLUDED.note, utilisateur_id = EXCLUDED.utilisateur_id;

INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note)
VALUES (1, 1, 2, 1, 'Devoir2', 15.0)
ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation) 
DO UPDATE SET note = EXCLUDED.note, utilisateur_id = EXCLUDED.utilisateur_id;

INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note)
VALUES (1, 1, 2, 1, 'Composition', 16.5)
ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation) 
DO UPDATE SET note = EXCLUDED.note, utilisateur_id = EXCLUDED.utilisateur_id;

COMMIT;

SELECT * FROM annees_scolaires WHERE est_active = false;
