<?php

require_once "vendeur.php";

class Article {
    public int $id;
    public string $name;
    public int $prix;
    public int $stock;
    public string $description;
    public Vendeur $vendeur;

    function __construct(int $id, int $prix, int $stock, string $name) {
        $this->id = $id;
        $this->name = $name;
        $this->prix = $prix;
        $this->stock = $stock;
        $this->description = "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras vitae erat a dolor aliquet vestibulum dignissim quis eros. Vivamus iaculis mi eu sem vulputate euismod.";
        $this->vendeur = new Vendeur();
    }
}


?>