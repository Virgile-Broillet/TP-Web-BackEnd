<?php

    session_start();

    include('td34modele.class.php');

    $TBS = new clsTinyButStrong();
    $ID = new ID();

    $cible = $_SERVER["PHP_SELF"];

    /*
    $login = "admin";
    $passwd = 1234;

    $resultat = $ID->verif($login, $passwd);

    if ($resultat == 1) {
        $message = "Identifiants corrects";
    } else {
        $message = "Login ou mot de passe incorrect";
    }
    */

    if (isset($_POST["login"])) {

        $resultat = $ID->verif($_POST["login"], $_POST["passwd"]);

        if ($resultat == 1) {

            $_SESSION["login"] = $_POST["login"];
            $_SESSION["passwd"] = $_POST["passwd"];
            $message = "Identifiants corrects";

        } else {

            $message = "Login ou mot de passe incorrect";

        }

        $TBS->LoadTemplate("td34vue-msg.tpl.html");
        $TBS->MergeField("message", $message);
        $TBS->MergeField("cible", $cible);
        $TBS->Show();

    } elseif (isset($_SESSION["login"]) && isset($_SESSION["passwd"])) {
        $resultat = $ID->verif($_SESSION["login"], $_SESSION["passwd"]);

        if ($resultat == 1) {
            /*
            $message = "Session OK";
            session_destroy();
            */

            if (!isset($_GET["action"])) {
                $cible = $_SERVER["PHP_SELF"] . "?action=suite";
                $message = "On continue !";

                $TBS->LoadTemplate("td34vue-msg.tpl.html");
                $TBS->MergeField("message", $message);
                $TBS->MergeField("cible", $cible);
                $TBS->Show();
            }else{
                switch($_GET["action"]){
                    case "suite":
                        $cible = $_SERVER["PHP_SELF"] . "?action=fin";
                        $message = "Il faut s'arrêter maintenant";

                        $TBS->LoadTemplate("td34vue-msg.tpl.html");
                        $TBS->MergeField("message", $message);
                        $TBS->MergeField("cible", $cible);
                        $TBS->Show();
                        break;
                    case "fin":
                        $cible = $_SERVER["PHP_SELF"];
                        $message = "Bye bye";

                        $TBS->LoadTemplate("td34vue-msg.tpl.html");
                        $TBS->MergeField("message", $message);
                        $TBS->MergeField("cible", $cible);
                        $TBS->Show();
                        break;

                    default:
                        $cible = $_SERVER["PHP_SELF"];
                        $message = "Action inconnue";

                        $TBS->LoadTemplate("td34vue-msg.tpl.html");
                        $TBS->MergeField("message", $message);
                        $TBS->MergeField("cible", $cible);
                        $TBS->Show();
                        break;
                }
            }
        }else{

            $message = "Session invalide, veuillez vous reconnecter";

        }

            $TBS->LoadTemplate("td34vue-msg.tpl.html");
            $TBS->MergeField("message", $message);
            $TBS->MergeField("cible", $cible);
            $TBS->Show();

        } else {
            $TBS->LoadTemplate("td34vue-form.tpl.html");
            $TBS->MergeField("cible", $cible);
            $TBS->Show();
        }
?>