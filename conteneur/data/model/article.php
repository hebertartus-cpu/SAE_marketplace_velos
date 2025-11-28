<?php

require_once "vendeur.php";

class Article {
    public int $id;
    public string $name;
    public int $prix;
    public int $stock;
    public string $description;
    public Vendeur $vendeur;

    function __construct() {
        $this->id = 1;
        $this->name = "Article";
        $this->prix = 1200;
        $this->stock = 2;
        $this->description = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras vitae erat a dolor aliquet vestibulum dignissim quis eros. Vivamus iaculis mi eu sem vulputate euismod.";
        $this->vendeur = new Vendeur();
    }
}


?>