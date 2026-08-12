<?php

require_once dirname(__DIR__). '/model/authModel.php';

function login() {

 $utilisateurs = getAllUtilisateur($email);

require_once dirname(__DIR__). '/view/connexion.html.php';

}