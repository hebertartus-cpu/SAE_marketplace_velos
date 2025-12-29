<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/clientDashboard.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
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
        <input class="searchbar" type="search" placeholder="Rechercher" >

        <div class="bouttons">
            <h3>Bonjour <?=session()->get('prenom')?> </h3>
        </div>
    </div>
</nav>
<div id="content">
    <div id="commandes">
        <h1>Mes Commandes</h1>
        <?php foreach($produits as $produit): ?>
        <div class="details_commande">
            <div class="premiere_ligne">
                <h3><?= $produit['produit']->nom?></h3>
                <h3><?=$produit['produit']->prix?>€</h3>
                <p>Qté : <?=$produit['commande']->quantite?></p>
            </div>
            <div class="deuxieme_ligne">
                <p>Article vendu par <span><?=$produit['vendeur']->prenom?> <?=$produit['vendeur']->nom?></span></p>
                <!--éventuellement faire du nom du vendeur un bouton vers sa boutique -->
            </div>
        </div>

        <?php endforeach; ?>
    </div>
    <div id="infos">
        <h1>Modifier mes Informations</h1>
        <form action="<?= base_url('public/Dashboard/modifInfos')?>" method="post">
            <div class="details_infos">
                <label for="mail">Email : </label>
                <input class="text_input" type="text" name="mail" value="<?=$user->mail?>">
                <label for="nom">Nom : </label>
                <input class="text_input" type="text" name="nom" value="<?=$user->nom?>">
                <label for="prenom">Prenom : </label>
                <input class="text_input" type="text" name="prenom" value="<?=$user->prenom?>">
            </div>
            <div class="details_infos">
                <label for="ancien_mdp">Mot de Passe : </label>
                <input class="text_input" type="password" name="ancien_mdp">
                <label for="nv_mdp">Nouveau Mot de Passe : </label>
                <input class="text_input" type="password" name="nv_mdp">
                <label for="confirm_mdp">Confirmer Mot de Passe : </label>
                <input class="text_input" type="password" name="confirm_mdp">
            </div>
            <?php if ($error == "mdp") : ?>
                <div id="error">
                    <p>Mot de passe incorrect</p>
                </div>
            <?php elseif ($error == "confirm") : ?>
                <div id="error">
                    <p>Mot de passe et confirmation différents</p>
                </div>
            <?php elseif ($error == "ok") : ?>
                <div id="done">
                    <p>Modification effectuée</p>
                </div>
            <?php endif; ?>

            <input id="button" type="submit" value="Modifier">
        </form>
    </div>
</div>
</body>
</html>
