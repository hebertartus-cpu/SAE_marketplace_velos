<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/modif_prod.css'); ?>">

    <title>Document</title>
</head>
<body>

    <nav class="navbar">
            <div class="box1_header">
                <a href="<?php echo base_url('public'); ?>">
                    <img class="logo" src="<?php echo base_url('public/assets/img/logo.jpg');?>">
                </a>
                <div class="display-categories">
                    <form action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
                    
                        </select>
                        <input type="submit" id="submit-button" style="display: none;">
                    </form>
                </div>
                <form id="search-form" action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
                    <?php if (session()->get('keyword') != NULL) :?>
                        <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" value="<?=session()->get('keyword')?>">
                    <?php else :?>
                        <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
                    <?php endif; ?>
                </form>    

                <div class="bouttons">
                    <?php if (session()->get('nom') == null) :?>
                        <button class="btn-type-1-inscription"><a href="<?php echo base_url('public/Inscription'); ?>">Inscription</a></button>
                        <button class="btn-type-1"><a href="<?php echo base_url('public/Connexion'); ?>">Connexion</a></button>
                    <?php else: ?>
                        <button class="btn-type-1"><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=session()->get('prenom')?> </a></button>
                        <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
                    <?php endif;?>
                </div>
            </div>
    </nav>
    <div class="main-box">
        <div class="ajout-box">
            <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
        <div class="prod-box">
            <div class="box1">
                <h1>Nom</h1>
                <img src="<?= base_url('public/assets/img/images.png') ?>" class="plus">
                <p>vfvzfuyvzfuyvvuzfuyvzy</p>
            </div>
            <div class="box1">
                <p>Changer Nom ?</p>
                <input type="text" class="btn-type-1">
                <p>Changer Desc ?</p>
                <input type="text" class="btn-type-1">
            </div>
            <div class="box2">
                <p>100$</p>
                <p>Stock Actuel:</p>
            </div>
            <div class="box1">
                <p>Changer Prix ?</p>
                <input type="text" class="btn-type-1">
                <button>+</button>
                <input type="text" class="btn-type-1">
                <button>-</button>
            </div>
            <div class="box1">
                <button>Appliquer les modifications</button>
                <button>Supprimer produit</button>
            </div>
        </div>
    
    </div>
    
</body>
</html>