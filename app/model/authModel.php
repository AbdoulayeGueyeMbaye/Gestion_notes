<?php

require_once dirname (__DIR__). '/core/database.php';

function getAllUtilisateurByEmail(string $email):array {

$db = connexionDB();

$sql = 'SELECT u.id, u.nom, u.email, u.mot_de_pass, r.libelle 
FROM utilisateurs u
LEFT JOIN roles r ON r.id = u.role_id
WHERE u.email = :email';

$stmt = $db->prepare($sql);
$stmt = $db->execute([

        'email'=>$email
]);

    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) {
       return null;
    }

    if (!password_verify($motdepass, $utilisateur['mot_de_pass'])) {
        return null;
    }

    unset($utilisateur['mot_de_pass']);
    return $utilisateur;
}