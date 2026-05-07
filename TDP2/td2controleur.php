<?php
require('tbs_class.php');
require('td2modele.class.php');

$TBS = new clsTinyButStrong;
$data = new FormData($_POST);

$tabChamps = [];
$tabValeurs = [];

foreach($data->getData() as $key => $value){
    $tabChamps[] = $key;
    $tabValeurs[] = $value;
}

$TBS->LoadTemplate('td2vue.tpl.html');

$TBS->MergeBlock('champ', $tabChamps);
$TBS->MergeBlock('valeur', $tabValeurs);

$TBS->Show();
?>