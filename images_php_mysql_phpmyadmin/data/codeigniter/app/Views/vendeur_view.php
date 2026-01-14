<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Vendeur : <?= $vendeur->nom ?></title>
    
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/couleurs.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/btn-profil.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/vendeur.css');?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="<?=base_url('assets/js/dropbtn.js')?>" defer></script>
    <script src="<?=base_url('assets/js/test.js')?>" defer></script>
    <script src="<?=base_url('assets/js/alertBox.js')?>" defer></script>
</head>
<body>
    <?php require_once('navbar.php'); ?>

    <div class="legal-container">
        <h1 class="legal-title"><i class="fa-solid fa-address-card"></i> Identification Vendeur</h1>

        <div class="info-row">
            <span class="info-label">Numéro Vendeur (ID)</span>
            <span class="info-value">#<?= str_pad($vendeur->id, 6, '0', STR_PAD_LEFT) ?></span>
        </div>

        <div class="info-row">
            <span class="info-label">Nom</span>
            <span class="info-value" style="text-transform: uppercase;"><?= $vendeur->nom ?></span>
        </div>

        <div class="info-row">
            <span class="info-label">Prénom</span>
            <span class="info-value"><?= $vendeur->prenom ?></span>
        </div>

        <div class="info-row">
            <span class="info-label">Adresse de contact</span>
            <span class="info-value">
                <a href="mailto:<?=$vendeur->mail?>"><?= $vendeur->mail ?></a>
            </span>
        </div>
    </div>

    <footer class="footer" style="margin-top: auto;">
        <div class="footergrossebox">
            <p class="line-credits" style="padding: 20px; color: white;">© 2024-2026, VéloScope.com Inc.</p>
        </div>
    </footer>
</body>
</html>