<?php

require_once dirname(__DIR__). '/model/authModel.php';

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function redirect(string $path = '/'): void
{
    $base = defined('BASE_PATH') ? BASE_PATH : '';
    header('Location: ' . $base . $path);
    exit;
}

function login()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = $_POST['email'];
        $motDePasse = $_POST['mot_de_passe'];

        $utilisateur = getUtilisateurByEmail($email);

        if ($utilisateur === null) {
            flash('danger', 'Email ou mot de passe incorrect');
            redirect('/');
        }

        if (!password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            flash('danger', 'Email ou mot de passe incorrect');
            redirect('/');
        }

        unset($utilisateur['mot_de_passe']);

        $_SESSION['user'] = $utilisateur;

        redirect('/note');
    }

    require_once dirname(__DIR__) . '/view/connexion.html.php';
}