<?php

function getInscriptionsByClasseAnnee($pdo, $classe_id, $annee_scolaire_id) {
    $sql = "SELECT 
                i.id AS inscription_id,
                e.id AS eleve_id,
                e.matricule,
                e.nom,
                e.prenom,
                c.nom AS classe_nom,
                a.libelle AS annee_libelle
            FROM inscriptions i
            JOIN eleves e ON i.eleve_id = e.id
            JOIN classes c ON i.classe_id = c.id
            JOIN annees_scolaires a ON i.annee_scolaire_id = a.id
            WHERE i.classe_id = :classe_id AND i.annee_scolaire_id = :annee_scolaire_id
            ORDER BY e.nom ASC, e.prenom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'classe_id' => $classe_id,
        'annee_scolaire_id' => $annee_scolaire_id
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function meInscrireEleve($pdo, $eleve_id, $classe_id, $annee_scolaire_id) {
    $sql = "INSERT INTO inscriptions (eleve_id, classe_id, annee_scolaire_id) 
            VALUES (:eleve_id, :classe_id, :annee_scolaire_id)
            ON CONFLICT (eleve_id, classe_id, annee_scolaire_id) DO NOTHING";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'eleve_id' => $eleve_id,
        'classe_id' => $classe_id,
        'annee_scolaire_id' => $annee_scolaire_id
    ]);
}
