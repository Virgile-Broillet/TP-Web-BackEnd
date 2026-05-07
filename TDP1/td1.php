<?php
    require('tbs_class.php');
    require('td1.class.php');

    $TBS = new clsTinyButStrong;

    $hw = new HelloWorld;
    $valeur = $hw->getN();
    
    $tableau_chaine = array("chaine0", "chaine1", "chaine2");
    $tab = new Tableau($tableau_chaine);
    
    $matrice_valeur = array(
        array(1, 3, 5),
        array(9, 0, 2),    
    );
    $mat = new Matrice($matrice_valeur);

    // chargement du template
    $TBS->LoadTemplate('td1.tpl.html');

    // affectation des variables pour le template
    $TBS->MergeField('valeur', $valeur);
    $TBS->MergeField('somme', $mat->sum());

    // affectation du bloc pour le tableau
    $TBS->MergeBlock('chaine', $tab->getTab());
    $TBS->MergeBlock('nombre', $mat->getTab());

    // affichage du résultat
    $TBS->Show();
?>