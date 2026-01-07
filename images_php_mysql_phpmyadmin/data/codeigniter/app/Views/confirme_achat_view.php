<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/confirmAchat.css'); ?>">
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
        <form id="search-form" action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
            <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
        </form>
        <div class="bouttons">
            <h3><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=session()->get('prenom')?> </a></h3>
            <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
        </div>
    </div>
</nav>
<div id="content">
    <div class="card">
        <ul>
            <li><h1><?= $product->nom?></h1></li>
            <li><div><img src="<?php echo base_url("public/assets/imageProduit/$product->id.jpg")?>" alt="produit"></div></li>
            <li><p><?=$product->desc?></p></li>
            <li>
                <ul class="acheter">
                    <li><h1 class="prix"><?=$product->prix * $quantite?>€</h1></li>
                    <li><h1 class="prix">quantite : <?=$quantite?></h1></li>
                </ul>
            </li>
        </ul>
    </div>
    <div id="achat-produit">
        <h2>Confirmation de l'achat</h2>
        <form action="<?= base_url('public/Product/achatConfirme')?>" method="post">
            <input id="button" type="submit" value="Confirmer l'achat">
        </form>
    </div>
</div>
