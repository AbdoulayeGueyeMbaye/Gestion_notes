<?php

require_once dirname(__DIR__). '/model/anneeScolaireModel.php';
require_once dirname(__DIR__). '/model/classeModel.php';
require_once dirname(__DIR__). '/model/periodeModel.php';
require_once dirname(__DIR__). '/core/database.php';

function note(){

    $classes = getAllListe("classes");
    $periodes = getAllListe("periodes");
    $matieres = getAllListe("matieres");

    $anneeScolaires = getAllAnneeScolaire();


require_once dirname(__DIR__). '/view/note.html.php';

}