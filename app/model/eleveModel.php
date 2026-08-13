<?php

require_once dirname (__DIR__). '/core/database.php';


function getElevesByClasse($classe_id, $annee_scolaire_id = null) {
    $db = connexionDB(); // <-- ici le changement

    if ($annee_scolaire_id) {
        $sql = "SELECT e.*, i.id AS inscription_id 
                FROM eleves e
                JOIN inscriptions i ON i.eleve_id = e.id
                WHERE i.classe_id = :classe_id AND i.annee_scolaire_id = :annee_id
                ORDER BY e.nom ASC, e.prenom ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute(['classe_id' => $classe_id, 'annee_id' => $annee_scolaire_id]);
    } else {
        $sql = "SELECT DISTINCT e.*, i.id AS inscription_id 
                FROM eleves e
                JOIN inscriptions i ON i.eleve_id = e.id
                WHERE i.classe_id = :classe_id
                ORDER BY e.nom ASC, e.prenom ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute(['classe_id' => $classe_id]);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEleveById($id) {
    $db = connexionDB();
    $stmt = $db->prepare("SELECT * FROM eleves WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addEleve($matricule, $nom, $prenom) {
    $db = connexionDB();
    $stmt = $db->prepare("INSERT INTO eleves (matricule, nom, prenom) VALUES (:matricule, :nom, :prenom)");
    return $stmt->execute([
        'matricule' => $matricule,
        'nom' => $nom,
        'prenom' => $prenom
    ]);
}