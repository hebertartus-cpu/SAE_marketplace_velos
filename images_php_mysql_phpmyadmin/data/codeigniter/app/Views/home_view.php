<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/cardArticle.css');?>">
    </head>
<body>
    <nav class="navbar">
            <div class="box1_header">
                <a href="<?php echo base_url('public'); ?>">
                    <img class="logo" src="<?php echo base_url('public/assets/img/logo.jpg');?>">
                </a>
                <div class="display-categories">
                    <form action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
                        <select class="categories" name="categorie" onchange="document.getElementById('submit-button').click()">
                            <option>Categorie</option>
                            <option value="tout">Tout</option>
                            <?php foreach ($categories as $categorie) :?>
                                <option value="<?=$categorie?>"><?=$categorie?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="submit" id="submit-button" style="display: none;">
                    </form>
                </div>
                <form id="search-form" action="<?php echo base_url('public/Home/recherche'); ?>" method="post">
                    <input class="searchbar" type="search" name="keyword" placeholder="Rechercher" >
                </form>    

                <div class="bouttons">
                    <?php if ($session->get('nom') == null) :?>
                        <button class="btn-type-1-inscription"><a href="<?php echo base_url('public/Inscription'); ?>">Inscription</a></button>
                        <button class="btn-type-1"><a href="<?php echo base_url('public/Connexion'); ?>">Connexion</a></button>
                    <?php else: ?>
                        <button class="btn-type-1"><a href="<?= base_url('public/Dashboard') ?>">Bonjour <?=$session->get('prenom')?> </a></button>
                        <button class="btn-type-1"><a href="<?= base_url('public/Connexion/deconnexion') ?>">Deconnexion</a></button>
                    <?php endif;?>
                </div>
            </div>
    </nav>
    <div class="main-title">
        <h1>Bienvenue sur VéloScope</h1>
        <h2>Le meilleur site de vente de vélo</h2>
        <p>Découvrez notre sélection de produits de qualité pour tous vos de sportif.</p>
    </div>
    <div class="carousel">
        <div class="carousel-slide">
            <img class="carousel-photo" src="<?php echo base_url('public/assets/img/img-test1.jpeg'); ?>" alt="img01" />
            <img src ="<?php echo base_url('public/assets/img/img-test2.jpeg'); ?>" alt="img02" class="carousel-photo"/>
            <img src ="<?php echo base_url('public/assets/img/img-test3.jpg'); ?>" alt="img03" class="carousel-photo"/>
        </div>
    </div>
    <div class="main-content">
        <div class="tri-box">
            <h1 >Trier par :</h1>
            <div class="tri-options">
                <fieldset class="fieldset">
                    <legend>Trier par prix</legend>
                    <div class="radio"><input type="radio" name="prix" value="croissant">Prix croissant</div>
                    <div class="radio"><input type="radio" name="prix" value="decroissant">Prix décroissant</div>
                </fieldset>
                <fieldset class="fieldset">
                    <legend>Trier par nom</legend>
                    <div class="radio"><input type="radio" name="nom" value="az">Nom A-Z</div>
                    <div class="radio"><input type="radio" name="nom" value="za">Nom Z-A</div>
                </fieldset>
                <h3 class="h3">Filtrer par catégorie :</h3>
                <div class="select-container">
                <label for="category-select">Choisir une catégorie :</label>
                <select id="category-select" class="category-select">
                    <option value="">-- Sélectionner --</option>
                    <option value="cat1">Catégorie 1</option>
                    <option value="cat2">Catégorie 2</option>
                    <option value="cat3">Catégorie 3</option>
                </select>
                </div>

                <button class="btn-apply-filters">Filtrer</button>
            </div>
        </div>
        <div class="diplay-card">
            <?php foreach ($products as $product): ?>
                <div class="card">
                    <ul>
                        <li><h1><?= $product->nom?></h1></li>
                        <li><div><img src="<?php echo base_url("public/assets/imageProduit/$product->id.jpg")?>" alt="produit"></div></li>
                        <li><p><?=$product->desc?></p></li>
                        <li>
                        <ul class="acheter">
                            <li><h1 class="prix"><?=$product->prix?>€</h1></li>
                            <li><button><a href="<?php echo base_url('public/Product/' . $product->id)?>">🛒</a></button></li>
                        </ul>
                        </li>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>

