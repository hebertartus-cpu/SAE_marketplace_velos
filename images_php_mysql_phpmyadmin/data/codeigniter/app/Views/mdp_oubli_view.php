<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/mdpoubli.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/couleurs.css'); ?>">
    <title>Document</title>
</head>
<body>
    <div class="connexion-card">
        <div class="duo">
            <img src="<?php echo base_url('public/assets/img/logo.jpg') ?>" class="logo">
            <h2 class="title">Mot de passe oublié</h2>
        </div>
        <p class="str-type1">Adresse mail :</p>
        <input type="text" class="info-btn" placeholder="Entrez votre adresse mail">
        <p class="piti-txt1">Aucun mail reçu : <a class="click-here" href="<?php echo base_url('public/Connexion/verifyInfo')?>">Cliquez ici</a></p>
        <div class="duo2">
            <button class="seconnecter">Envoyer mail</button>
            <button class="seconnecter"><a href="<?php echo base_url('public/Connexion') ?>">Retour à la page de connexion</a></button>
        </div>
    </div>
    
</body>
</html>