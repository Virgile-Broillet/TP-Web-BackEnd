<?php

require_once('connect.inc.php');
require_once('tbs_class.php');
require_once('td5modele.class.php');

try {

    $TBS = new clsTinyButStrong();

    $pdo = new PDO(
        "mysql:host=$host;dbname=$DB;charset=utf8",
        $login,
        $pswd
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $etatConnexion = "Connexion réussie";

} catch (Exception $e) {

    $etatConnexion = $e->getMessage();
}

// ✔ Nouveau modèle
$qmat = new RQ1(
    $pdo,
    $TBS,
    "SELECT * FROM matiere",
    "td5vue.tpl.html"
);

// Exécution + affichage
$qmat->executer();
$qmat->afficher();

?>