<?php

require_once "utilisateur.php";

class Vendeur extends Utilisateur {

    public int $ca;

    function __construct() {
        $this->id = 1;
        $this->mail = "vendeur@mail.com";
        $this->password = "vendeur";
        $this->ca = 12000;
    }

}

?>