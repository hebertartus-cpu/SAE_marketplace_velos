<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/modifProduit.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/cardArticle.css'); ?>">
</head>
<body>
<nav class="navbar">
    <div class="box1_header">
        <a href="<?php echo base_url('public'); ?>">
            <img class="logo" src="<?php echo base_url('public/assets/img/logo.jpg');?>">
        </a>
        <div class="display-categories">
            <button class="categories">Catégories v</button>
            <ul>
                <li><a>test1</a></li>
                <li><a>test2</a></li>
                <li><a>test3</a></li>
                <li><a>test4</a></li>
                <li><a>test5</a></li>
                <li><a>test6</a></li>
                <li><a>test7</a></li>
                <li class="last-li"><a>test8</a></li>
            </ul>
        </div>
        <form action="<?php echo base_url('public/Home/searchbar'); ?>" method="post">
            <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
        </form>    

        <div class="bouttons">
            <h3><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=session()->get('prenom')?> </a></h3>
            <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
        </div>
    </div>
</nav>
<div id="content">
    <div id="modif_produit">
        <h1>Modifier un Produit</h1>
        <form action="<?= base_url('public/ModifProduit/modifProduit/')?>" method="post" enctype="multipart/form-data">
             <div class="details_modif">
                    <input type="hidden" name="id" value="<?= $product->id ?>">
                    <label for="nom_produit">Nom : </label>
                    <input class="text_input" type="text" name="nom" value="<?= session()->get('nom_produit') ?>">
                    <label for="prix">Prix (€) : </label>
                    <input class="text_input" type="text" name="prix" value="<?= session()->get('prix') ?>">
                    <label for="stock">Stock : </label>
                    <input class="text_input" type="text" name="stock" value="<?= session()->get('stock') ?>">
                    <label for="categorie" >Categorie : </label>
                    <select name="categorie" id="category-select">
                        <option value="VTT" <?= session()->get('categorie') == 'VTT' ? 'selected' : '' ?>>VTT</option>
                        <option value="VTC" <?= session()->get('categorie') == 'VTC' ? 'selected' : '' ?>>VTC</option>
                        <option value="Velo de Ville" <?= session()->get('categorie') == 'Velo de Ville' ? 'selected' : '' ?>>Velo de Ville</option>
                        <option value="Cargo" <?= session()->get('categorie') == 'Cargo' ? 'selected' : '' ?>>Cargo</option>
                    </select>
                    <label for="desc">Description : </label>
                    <textarea class="text_input" name="desc" rows="5" cols="33" placeholder="Description du produit..."><?= session()->get('desc') ?></textarea>
                    <label for="image">Image du produit :</label>
                    <input type="file" name="image" accept="image/*">
                </div>
            <input id="button" type="submit" value="Modifier">
        </form>
    </div>
</div>
</body>
</html>
