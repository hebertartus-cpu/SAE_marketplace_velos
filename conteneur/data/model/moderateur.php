<?php

require_once "utilisateur.php";

class Moderateur extends Utilisateur {

    function __construct() {
        $this->id = 1;
        $this->mail = "mod@mail.com";
        $this->password = "mod";
    }
}

?>