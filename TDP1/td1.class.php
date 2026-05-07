<?php

    class HelloWorld {
        private $n = "Hello World!";

        public function getN() {
            return $this->n;
        }
    }

    class Tableau {
        // changer en protected pour que la classe Matrice puisse y accéder
        protected $t;

        function __construct($param_tab) {
            $this->t = $param_tab;
        }

        public function getTab() {
            return $this->t;
        }
    }

    class Matrice extends Tableau {

        public function getTab() {
            $result = [];
            foreach ($this->t as $ligne) {
                foreach ($ligne as $valeur) {
                    $result[] = $valeur;
                }
            }
        return $result;
        }

        public function sum() {

            $total = 0;
            // ligne 
            foreach ($this->t as $ligne) {
                // colonne 
                foreach ($ligne as $valeur) {
                    $total += $valeur;
                }
            }

            return $total;
        }
    }
?>