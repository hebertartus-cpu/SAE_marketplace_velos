# Informations générales
## Groupe
Groupe : 4

Equipe : 5

Membres :
 - Hébert Artus
 - Gloannec Paul
 - Blanchet Alex
 - Fenart Baptiste

**Nom Site : Véloscope** 

**Slogan : Le Marché Complet du Vélo**

# Déploiement

- Cloner le dépot.
    ```bash
    git clone https://gitlab.univ-nantes.fr/pub/but/but2/sae/groupe4/eq_4_05_blanchet-alex_fenart-baptiste_gloannec-paul_hebert-artus.git
    ```

- Dans un terminal, se placer à la racine du projet.
- Exécuter les commandes suivantes.
    ```bash
    cd images_php_mysql_phpmyadmin
    ./scripts/create.sh
    ```
    La création et le remplissage de la base de données sont faits dans le fichier `create.sh` après le lancement du conteneur par ce même fichier.

Pour que cela fonctionne, le fichier `.env` ([`images_php_mysql_phpmyadmin/data/codeigniter/.env`](images_php_mysql_phpmyadmin/data/codeigniter/.env)) doit être configuré de la manière suivante.

### fichier `.env`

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

# Informations utilisateurs par défaut

|identifiant      |mot de passe|rôle      |
|-----------------|------------|----------|
|client1@velos.fr |client123   |client    |
|client2@velos.fr |client456   |client    |
|vendeur1@velos.fr|vendeur123  |vendeur   |
|vendeur2@velos.fr|vendeur456  |vendeur   |
|admin1@velos.fr  |admin123    |moderateur|