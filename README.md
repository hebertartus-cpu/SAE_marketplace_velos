# 🚲 Véloscope — Le Marché Complet du Vélo

Site web de vente de vélos en ligne, développé en **PHP avec CodeIgniter 4** et déployé avec **Docker** (PHP, MySQL, phpMyAdmin).

> Projet universitaire — SAÉ semestre 3 (BUT, université de Nantes).
> Groupe 4 — Équipe 5.

---

##  Équipe

- Hébert Artus
- Gloannec Paul
- Blanchet Alex
- Fenart Baptiste

##  Présentation

**Véloscope** est une boutique en ligne de vélos : VTT, VTC, vélos de ville et vélos cargo. Les clients peuvent choisir leur vélo, y ajouter des options (garde-boue, assurance, livraison montée) et sélectionner leur mode de livraison. Trois rôles existent : client, vendeur et modérateur.

Ce dépôt ne contient pas seulement le site : la SAÉ regroupe plusieurs volets, tous rassemblés ici.

| Volet | Contenu |
|-------|---------|
| 🌐 **Site web** | Application CodeIgniter 4 et son environnement Docker (`images_php_mysql_phpmyadmin`) |
| 🧩 **Design patterns** | Rapport et implémentation de trois patterns : Factory, Decorator, Strategy (dossier `rapportDP`) |
| 📡 **Réseau** | Partie réseau du projet (dossier `sae_reseau`) |
| 📣 **Communication** | Dossier de communication d'entreprise (5 à 6 pages) : identité, stratégie externe, communication interne, RGPD |
| 🔍 **Analyse** | Recueil des exigences et analyse : diagramme de cas d'utilisation, scénarios (diagrammes d'activités), diagramme de classes d'analyse, selon une démarche itérative inspirée de l'Unified Process |

##  Rapport de design patterns (`rapportDP`)

Le rapport justifie, illustre (UML) et implémente trois design patterns dans le site :

| Pattern | Rôle dans Véloscope |
|---------|---------------------|
| **Factory** | `ProductEntity::fabrique()` crée la bonne sous-classe de vélo (`VTT`, `VTC`, `VeloVille`, `VeloCargo`) selon sa catégorie. |
| **Decorator** | Les options (`OptionGardeBoue`, `OptionAssurance`, `OptionLivraisonMontee`) s'ajoutent dynamiquement à un vélo et modifient son prix et sa description. |
| **Strategy** | `ShippingContext` calcule les frais de livraison selon le mode choisi (`LivraisonStandard`, `LivraisonExpress`, `LivraisonPointRelais`). |

##  Partie réseau (`sae_reseau`)

Le dossier `sae_reseau` contient la partie réseau du projet.

## Communication et Analyse

- **Communication** : dossier présentant l'entreprise (nom, logo, slogan), sa stratégie de communication externe (cible, canaux, relation client), son organisation interne (rôles, outils, réunions) et le respect des contraintes légales (RGPD, sécurité des données).
- **Analyse** : formalisation des exigences fonctionnelles, diagramme de cas d'utilisation, diagrammes d'activités et diagramme de classes d'analyse.


##  Déploiement

### Prérequis

- [Docker](https://docs.docker.com/get-docker/) installé et lancé.
- Git.

### Installation

1. Cloner le dépôt :
   ```bash
   git clone https://gitlab.univ-nantes.fr/pub/but/but2/sae/groupe4/eq_4_05_blanchet-alex_fenart-baptiste_gloannec-paul_hebert-artus.git
   ```
2. Se placer à la racine du projet, puis lancer le script de création :
   ```bash
   cd images_php_mysql_phpmyadmin
   ./scripts/create.sh
   ```
   Ce script lance le conteneur, puis crée et remplit la base de données.
3. Ouvrir le site : <http://localhost:8080/>

### Configuration du fichier `.env`

Pour que le déploiement fonctionne, le fichier [`images_php_mysql_phpmyadmin/data/codeigniter/.env`](images_php_mysql_phpmyadmin/data/codeigniter/.env) doit contenir :

```bash
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = mysql
database.default.database = tp
database.default.username = user
database.default.password = pass
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> ⚠️ Cette configuration est prévue pour un environnement de **développement** uniquement.

##  Comptes de test

| Identifiant | Mot de passe | Rôle |
|-------------|--------------|------|
| client1@velos.fr | client123 | client |
| client2@velos.fr | client456 | client |
| vendeur1@velos.fr | vendeur123 | vendeur |
| vendeur2@velos.fr | vendeur456 | vendeur |
| admin1@velos.fr | admin123 | modérateur |
