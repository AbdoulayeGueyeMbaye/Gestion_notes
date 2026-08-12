<?php

require_once dirname (__DIR__). '/core/database.php';

function getAllAnneeScolaire():array {

$db = connexionDB();

$sql = 'SELECT * FROM annees_scolaires WHERE est_active = true';

return query($db, $sql, false);

}