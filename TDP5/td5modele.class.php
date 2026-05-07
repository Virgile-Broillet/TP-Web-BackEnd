<?php

class Requete {

    protected $pdo;
    protected $tbs;
    protected $req;
    protected $gab;
    protected $data;

    public function __construct($pdo, $tbs, $req, $gab) {
        $this->pdo = $pdo;
        $this->tbs = $tbs;
        $this->req = $req;
        $this->gab = $gab;
    }

    public function executer() {

        $stmt = $this->pdo->prepare($this->req);
        $stmt->execute();

        $this->data = $stmt->fetchAll();
    }
}

class RQ1 extends Requete {

    public function afficher() {

        $this->executer();
        $this->tbs->LoadTemplate($this->gab);
        $this->tbs->MergeBlock('matieres', $this->data);
        $this->tbs->Show();
    }
}

?>