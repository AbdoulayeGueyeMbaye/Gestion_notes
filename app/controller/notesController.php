<?php

require_once dirname(__DIR__). '/model/anneeScolaireModel.php';
require_once dirname(__DIR__). '/model/classeModel.php';
require_once dirname(__DIR__). '/model/periodeModel.php';
require_once dirname(__DIR__). '/model/eleveModel.php';
require_once dirname(__DIR__). '/model/evaluationModel.php';
require_once dirname(__DIR__). '/model/inscriptionModel.php';

require_once dirname(__DIR__). '/core/database.php';

function note(){

    $classes = getAllListe("classes");
    $periodes = getAllListe("periodes");
    $matieres = getAllListe("matieres");

    $anneeScolaires = getAllAnneeScolaire();


require_once dirname(__DIR__). '/view/note.html.php';

}

function saveNotes() {
    $pdo = connexionDB();

    $classeId = (int)($_POST['classe_id'] ?? 0);
    $matiereId = (int)($_POST['matiere_id'] ?? 0);
    $periodeId = (int)($_POST['periode_id'] ?? 0);
    $rawNotes = $_POST['notes'] ?? [];

    if (!$classeId || !$matiereId || !$periodeId || empty($rawNotes)) {
        header("Location: index.php?action=index&error=" . urlencode("Données incomplètes."));
        exit;
    }

    if (!isMatiereInClasse($pdo, $classeId, $matiereId)) {
        header("Location: index.php?action=index&classe_id=$classeId&matiere_id=$matiereId&periode_id=$periodeId&error=" . urlencode("Aucun élève de cette classe n'est inscrit dans cette matière."));
        exit;
    }

    $evaluationsPayload = [];
    foreach ($rawNotes as $keyId => $grades) {
        // $keyId can be inscription_id or eleve_id
        $evaluationsPayload[] = [
            'inscription_id' => (int)$keyId,
            'eleve_id' => (int)$keyId,
            'd1' => isset($grades['d1']) ? (float)$grades['d1'] : 0.0,
            'd2' => isset($grades['d2']) ? (float)$grades['d2'] : 0.0,
            'comp' => isset($grades['comp']) ? (float)$grades['comp'] : 0.0,
        ];
    }

    try {
        saveFullEvaluationsTransaction($pdo, $classeId, $matiereId, $periodeId, $evaluationsPayload, 1);
        header("Location: index.php?action=index&classe_id=$classeId&matiere_id=$matiereId&periode_id=$periodeId&success=1");
        exit;
    } catch (Exception $e) {
        header("Location: index.php?action=index&classe_id=$classeId&matiere_id=$matiereId&periode_id=$periodeId&error=" . urlencode("Erreur lors de l'enregistrement transactionnel : " . $e->getMessage()));
        exit;
    }
}
