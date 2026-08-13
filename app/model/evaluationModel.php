<?php

function getEvaluationsForClasseMatierePeriode($pdo, $classe_id, $matiere_id, $periode_id, $annee_scolaire_id = 2) {
    $sql = "SELECT 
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
            JOIN matiere_classe mc ON (mc.classe_id = i.classe_id AND mc.matiere_id = :matiere_id)
            LEFT JOIN evaluations ev ON (ev.inscription_id = i.id AND ev.matiere_classe_id = mc.id AND ev.periode_id = :periode_id)
            WHERE i.classe_id = :classe_id AND i.annee_scolaire_id = :annee_scolaire_id
            GROUP BY i.id, e.id, e.matricule, e.nom, e.prenom, mc.coefficient
            ORDER BY e.nom ASC, e.prenom ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'classe_id' => $classe_id,
        'matiere_id' => $matiere_id,
        'periode_id' => $periode_id,
        'annee_scolaire_id' => $annee_scolaire_id
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function saveFullEvaluationsTransaction($pdo, $classe_id, $matiere_id, $periode_id, $evaluations_payload, $utilisateur_id = 1) {
    try {
        $pdo->beginTransaction();

        // 1. Récupérer l'ID matiere_classe
        $stmtMC = $pdo->prepare("SELECT id FROM matiere_classe WHERE classe_id = :classe_id AND matiere_id = :matiere_id");
        $stmtMC->execute(['classe_id' => $classe_id, 'matiere_id' => $matiere_id]);
        $matiereClasseId = $stmtMC->fetchColumn();

        if (!$matiereClasseId) {
            throw new Exception("Cette matière n'est pas assignée à cette classe.");
        }

        // 2. Préparer la requête d'UPSERT dans la table evaluations
        $sqlUpsert = "INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note)
                      VALUES (:inscription_id, :matiere_classe_id, :periode_id, :utilisateur_id, :type_evaluation, :note)
                      ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation)
                      DO UPDATE SET note = EXCLUDED.note, utilisateur_id = EXCLUDED.utilisateur_id, date_evaluation = CURRENT_DATE";

        $stmtUpsert = $pdo->prepare($sqlUpsert);

        $typesMap = [
            'd1' => 'Devoir1',
            'd2' => 'Devoir2',
            'comp' => 'Composition'
        ];

        foreach ($evaluations_payload as $item) {
            $inscriptionId = (int)($item['inscription_id'] ?? 0);

            // Si l'inscription_id n'est pas fourni direct, retrouver l'inscription via eleve_id
            if (!$inscriptionId && isset($item['eleve_id'])) {
                $stmtIns = $pdo->prepare("SELECT id FROM inscriptions WHERE eleve_id = :eleve_id AND classe_id = :classe_id ORDER BY id DESC LIMIT 1");
                $stmtIns->execute(['eleve_id' => (int)$item['eleve_id'], 'classe_id' => $classe_id]);
                $inscriptionId = $stmtIns->fetchColumn();
            }

            if (!$inscriptionId) {
                continue;
            }

            foreach ($typesMap as $key => $typeEnum) {
                $valNote = isset($item[$key]) ? (float)$item[$key] : 0.0;
                $stmtUpsert->execute([
                    'inscription_id' => $inscriptionId,
                    'matiere_classe_id' => $matiereClasseId,
                    'periode_id' => $periode_id,
                    'utilisateur_id' => $utilisateur_id,
                    'type_evaluation' => $typeEnum,
                    'note' => $valNote
                ]);
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
