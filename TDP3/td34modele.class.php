<?php 

    include('tbs_class.php');

    class ID {
        private $login = "admin";
        private $passwd = "1234";

        public function verif($param_login, $param_passwd) {
            if ($this->login == $param_login && $this->passwd == $param_passwd) {
                return 1;
            } else {
                return 0;
            }
        }
    }

?>