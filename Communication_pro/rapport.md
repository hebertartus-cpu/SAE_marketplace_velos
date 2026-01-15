# Rapport Communication et fonctionnalités


Pour gérer les accès aux fonctionnalités, notre site étant une marketplace, nous avons décidé d’avoir trois rôles différents :

- Client

- Vendeur

- Modérateur

Chacun a accès à certaines fonctionnalités en fonction de son rôle.

Avant de décrire chaque accès et chaque fonctionnalité, nous allons expliquer comment se déroule le système de login.

## 1. Login

### A. Inscription

![](img/inscription.png)

Lorsqu’un utilisateur arrive pour la première fois sur le site, il n’est pas connecté.
Il existe un bouton Inscription présent sur la navbar, visible uniquement si l’utilisateur n’est pas connecté.

En cliquant dessus, l’utilisateur arrive sur une page d’inscription où il doit renseigner :

- Nom

- Prénom

- Mail

- Mot de passe

L’inscription est faisable uniquement si tous les champs sont remplis et si l’adresse e-mail n’est pas déjà utilisée.

La page d’inscription est accessible partout via la navbar et via un lien présent sur la page de connexion.

### B. Connexion

![](img/connexion.png)

Une fois le compte créé, l’utilisateur est directement connecté.
Cependant, s’il a besoin de se reconnecter, il existe un bouton Connexion dans la navbar, à côté de Inscription.

Sur la page de connexion, l’utilisateur doit renseigner :

- Son mail

- Son mot de passe

Si les identifiants sont corrects, l’utilisateur est connecté.
Sinon, un message s’affiche :
« Mot de passe ou identifiant incorrect ».

La page de connexion est accessible partout via la navbar et via un lien présent sur la page d’inscription.

### C. Mot de passe oublié

![](img/mdpoubli.png)


Si l’utilisateur oublie son mot de passe, il peut le réinitialiser via la page Mot de passe oublié.




## 2. Fonctionnalités globales du site
### A. Page Home

![](img/home.png)


La page d’accueil contient de nombreuses informations présentant le site.
Elle affiche les différents produits disponibles et propose, sur la gauche, une interface permettant de trier les articles de différentes manières :

- Par catégories

- Par ordre alphabétique

- Par prix

### B. Page Produit

![](img/prod1.png)


Chaque produit possède une page dédiée contenant :

- Son nom

- Une photo

- Sa description

- Son stock

- Le vendeur associé

![](img/prod2.png)



Le reste de la page affiche les autres produits disponibles sur le site.

En cliquant sur Acheter, l’utilisateur est redirigé :

- Vers la page de connexion s’il n’est pas connecté

- Vers la page d’achat du produit s’il est connecté


### C. Page d’achat produit

![](img/achat.png)

Sur cette page, après que l’utilisateur se soit connecté et ait choisi un article, un résumé de l’achat s’affiche avec :

- Un bref rappel du produit choisi

- Le prix et les charges impliquées

- La possibilité de se faire livrer plus rapidement

- L’ajout de suppléments (exemple : assurance)

### D. Page Vendeur

![](img/vendeurid.png)

Courte page montrant toutes les informations du vendeur liées à l’article choisi.

### E. Page Mentions légales

![](img/credits.png)

Longue page présentant complètement le site Véloscope.

## 3. Fonctionnalités liées aux rôles
### A. Fonctionnalités du Client

![](img/dashcli.png)

Un client a accès à :

![](img/modifsinfos.png)



- Une page permettant de modifier ses informations personnelles :

    - Nom

    - Prénom

    - Mail

    - Mot de passe

![](img/comm1.png)

- Une page résumant toutes les commandes qu’il a passées :

    - Si aucune commande n’a été passée, un texte informatif s’affiche

    - Sinon, l’utilisateur peut consulter ses commandes, les annuler s’il change d’avis ou les supprimer après livraison

![](img/comm2.png)

- Un bouton Devenir vendeur qui transforme le rôle du client en vendeur

- Un bouton Se déconnecter

- Un bouton Supprimer son profil


### B. Fonctionnalités du Vendeur

![](img/dashvend.png)

Un vendeur a accès à :

- Une page permettant de modifier ses informations personnelles

- Une page résumant toutes les commandes qu’il a passées (commandes personnelles)

![](img/livraison.png)


- Une page Ventes montrant toutes les commandes passées par les clients ayant choisi un de ses articles. Le vendeur peut :

    - Valider une commande : passage de l’état En cours à Livrée

    - Refuser une commande : suppression de la commande de la liste des ventes et de la liste des commandes du client

![](img/magasin.png)


- Une page Magasin affichant tous les produits que le vendeur a mis en ligne :

    - Trier l’affichage de ses produits et rechercher des produits spécifiques

    - Modifier un produit (nom, description, image, prix, stock)

    - Supprimer un produit, ce qui retire le produit du catalogue du site

![](img/modifprod.png)

- Une page pour modifier un produit

![](img/ajoutprod.png)

- Une page pour ajouter un produit

- Un bouton Se déconnecter

- Un bouton Supprimer son profil. Supprimer son profil vendeur retire automatiquement tous les produits mis en vente. 


### C. Fonctionnalités du Modérateur

![](img/dashmod.png)

Un modérateur a accès à :

- Une page permettant de modifier ses informations personnelles

- Une page résumant toutes les commandes qu’il a passées (commandes personnelles)

- Une page affichant toutes les commandes passées par tous les utilisateurs, avec la possibilité d’annuler n’importe quelle commande

- Une page affichant tous les produits disponibles sur le site. Le modérateur peut :

    - Trier l’affichage des produits et rechercher des produits spécifiques

    - Modifier un produit (nom, description, image, prix, stock)

    - Supprimer un produit, ce qui retire le produit du catalogue du site


![](img/modo.png)


- Une page affichant tous les utilisateurs du site avec leurs informations personnelles (hors mots de passe) et leur rôle. Le modérateur peut :

    - Trier et rechercher des utilisateurs

    - Changer un vendeur en client (ce qui supprime automatiquement sa boutique)

    - Changer un client en vendeur

    - Bannir un utilisateur (un modérateur ne peut pas être banni)

- Un bouton Se déconnecter

- Un bouton Supprimer son profil



## 4. Cookies et sessions

Nous utilisons des cookies et des sessions afin de gérer l’authentification des utilisateurs et sécuriser l’accès aux fonctionnalités du site.

### A. Cookies

Les cookies permettent de conserver l’état de connexion de l’utilisateur.
Ils stockent un identifiant de session qui permet de reconnaître l’utilisateur lors de sa navigation sur le site et de faciliter une reconnexion ultérieure.

Aucune information sensible (comme le mot de passe) n’est stockée dans les cookies.




# DOSSIER DE COMMUNICATION (SAE d'il y'a 2 ans)

**Entreprise de vente en ligne – Veloscope**

## Partie 1 : Présentation de l’entreprise (Communication externe) 
### 1) Nom de l’entreprise


**Nom : Veloscope**

**Justification du choix du nom :**

Le nom Veloscope est une contraction des mots vélo et scope (du grec skopein, observer, explorer). Il évoque à la fois l’univers du cyclisme et une vision globale du marché du vélo.

**Ce nom est :**

- Court et mémorisable

- Facile à prononcer en français

- Évocateur de l’activité : une plateforme dédiée au vélo

- Moderne, en adéquation avec un projet web et une marketplace en ligne

Veloscope véhicule l’image d’une entreprise spécialisée, dynamique et accessible, tournée vers les passionnés de cyclisme comme vers les utilisateurs occasionnels.

### 2) Logo de l’entreprise

**Description du logo :**

Le logo Veloscope représente un cycliste stylisé en mouvement à l’intérieur d’un cercle, accompagné du nom de l’entreprise et de son slogan :

### « Le Marché Complet du Vélo ».

**Justification du design :**

- Le cycliste en mouvement symbolise la mobilit ,la vitesse, l’efficacité, l’usage quotidien du vélo

- Le cercle évoque les roues du vélo, l’idée de communauté, une marketplace complète et fermée (un peu comme un écosystème)

*Les couleurs :*

- Vert : écologie, mobilité douce, engagement environnemental

- Bleu foncé : confiance, sécurité, fiabilité (éléments clés pour une plateforme e-commerce)

*Le style graphique simple et moderne :*

- Favorise la lisibilité

- S’adapte bien au web et aux supports numériques

- Renforce l’image professionnelle du site

Le logo reflète ainsi les valeurs fondamentales de Veloscope : passion du vélo, sécurité, accessibilité et modernité.

**(En plus le logo est intégré au site web et visible sur toutes les pages, renforçant la cohérence de l’identité visuelle.)**

### 3) Slogan

Le slogan est :
**« Le Marché Complet du Vélo »**

**Justification du slogan :**

Ce slogan met en avant la proposition de valeur principale de Veloscope :

- Une plateforme qui regroupe :

    - Vélos de différentes catégories

    - Produits neufs et d’occasion

    - Une offre large grâce à un modèle de marketplace collaborative

- Le slogan est :

    - Court

    - Facilement mémorisable

    - Compréhensible immédiatement

    - Cohérent avec l’activité et le positionnement du site

Il renforce l’idée que Veloscope est une référence centrale pour tout ce qui concerne le vélo.

## Partie 2 : Stratégie de communication externe

### 1) Cible clientèle

#### a) Profil des clients ciblés

Veloscope s’adresse à une clientèle variée, unie par un intérêt commun pour le vélo. La plateforme cible principalement :

- Âge :

    - 18 à 55 ans

- Catégorie socio-professionnelle :

    - Étudiants

    - Actifs (employés, cadres, indépendants)

    - Auto-entrepreneurs et professionnels du cycle

    - Particuliers vendeurs occasionnels

- Centres d’intérêt :

    - Cyclisme (loisir, sport, mobilité urbaine)

    - Mobilité durable

    - Sport et bien-être

    - Technologie et achats en ligne

    - Seconde main et consommation responsable

- Comportement d’achat :

    - Acheteurs réguliers sur Internet

    - Sensibles au rapport qualité/prix

    - À la recherche d’une plateforme fiable et sécurisée

    - Comparateurs d’offres (neuf / occasion)


Veloscope s’adresse également à une cible secondaire composée de vendeurs :
- En effet Véloscope s'adresse aussi à:

    - Des boutiques de vélo indépendantes

    - Des réparateurs et professionnels du cycle

    - Des particuliers souhaitant revendre du matériel

#### b) Justification du choix de la cible

Le vélo concerne aujourd’hui un public très large, allant du cycliste urbain occasionnel au passionné sportif.

Le modèle de marketplace adopté par Veloscope permet de répondre efficacement à cette diversité :

- Les acheteurs bénéficient d’un large choix de produits

- Les vendeurs profitent d’une visibilité accrue sans créer leur propre site

- La plateforme répond aux nouvelles habitudes de consommation :

    - Digitalisation des achats

    - Sensibilité écologique

    - Développement du marché de l’occasion

Ce positionnement permet à Veloscope de s’inscrire dans une dynamique actuelle et durable.

### 2) Stratégie de communication
#### a) Choix des canaux de communication externe

Pour toucher efficacement sa cible, Veloscope adopte une stratégie de communication principalement digitale, en cohérence avec son activité de vente en ligne.

1. Réseaux sociaux

    - Instagram : visuels de vélos, nouveautés, promotions, mises en avant de vendeurs

    - Facebook : communication communautaire, actualités, événements, support client

    - TikTok (optionnel) : vidéos courtes, conseils vélo, démonstrations produits

2. Email marketing

    - Newsletter mensuelle

    - Emails transactionnels (confirmation de commande, suivi, notifications)

    - Emails promotionnels ciblés (offres, nouveautés, mises en avant)

3. Publicité en ligne

    - Publicités sur les réseaux sociaux (Meta Ads)

    - Référencement payant (Google Ads)

    - Mise en avant de catégories spécifiques (VTT, vélos électriques, accessoires)

4. Référencement naturel (SEO)

    - Optimisation des pages produits

    - Contenus informatifs (FAQ, descriptions détaillées)

    - Amélioration de la visibilité sur les moteurs de recherche

#### b) Utilisation des canaux pour toucher efficacement la cible

Veloscope adopte une communication :

- Visuelle (photos de produits, logo identifiable)

- Pédagogique (explication du fonctionnement de la marketplace)

- Rassurante (sécurité, garanties, RGPD)

Exemples d’actions concrètes :

- Publication régulière de contenus sur les réseaux sociaux

- Mise en avant de produits populaires ou responsables

- Emails personnalisés selon le profil utilisateur (acheteur / vendeur)

L’objectif est de créer une relation de confiance durable avec les utilisateurs tout en favorisant l’engagement.

### 3) Politique de relation client
#### a) Gestion de la relation client

La satisfaction client est un élément central de la stratégie de communication de Veloscope.

La plateforme met en place plusieurs dispositifs pour accompagner les utilisateurs avant, pendant et après l’achat.

Outils et services proposés :

- Service client accessible par email

- Accompagnement en cas de litige entre acheteur et vendeur

- Interface utilisateur claire et intuitive

- Notifications automatiques (commandes, paiements, messages)

Veloscope agit comme intermédiaire de confiance entre acheteurs et vendeurs.

#### b) Amélioration de l’expérience utilisateur

Pour répondre aux attentes des clients, Veloscope s’engage à :

- Offrir un site sécurisé et fluide

- Protéger les données personnelles (conformité RGPD)

- Garantir la transparence des informations (prix, vendeurs, conditions)

- Faciliter la gestion des comptes utilisateurs

- Proposer un suivi des commandes et un service après-vente réactif

Cette politique vise à fidéliser les utilisateurs, renforcer l’image de sérieux de la plateforme et surtout encourager le bouche-à-oreille positif

## Partie 3 : Communication interne


### 1) Organisation interne de l’entreprise

Dans le cadre du projet Veloscope, l’entreprise est organisée sous la forme d’une équipe projet, composée de quatre membres.
Chaque membre endosse un rôle précis afin d’assurer une répartition efficace des tâches et une bonne coordination globale.

#### a) Répartition des rôles

Artus – Chef de projet & coordinateur général, l est responsable :

- De la coordination globale du projet

- Du respect des délais

- De la cohérence sur les aspects techniques

- De la validation finale des choix stratégiques

Ce rôle est central pour assurer le bon déroulement du projet et faire le lien entre les différents membres de l’équipe.

Paul – Développeur web / Back-end, ilest chargé principalement des aspects techniques liés au développement du site :

- Mise en place de la structure du site web

- Gestion de la base de données

- Développement des fonctionnalités (comptes utilisateurs, rôles, marketplace)

- Sécurité et bon fonctionnement du site

Son rôle est essentiel pour garantir la stabilité et la fiabilité technique de la plateforme.

Alex – Développeur web / Front-end & UX, il est responsable de l’interface utilisateur et de l’expérience utilisateur :

- Conception de l’interface graphique

- Intégration HTML/CSS

- Ergonomie et navigation du site

- Adaptation du design aux différents supports (responsive design)

Ce rôle permet de proposer un site clair, moderne et agréable à utiliser.

Baptiste – Responsable communication & marketing digital, il est en charge de la communication externe et interne :

- Définition de l’identité visuelle (logo, charte graphique)

- Rédaction des contenus (présentation, descriptions, pages informatives)

- Stratégie de communication digitale

- Réflexion sur la relation client et la fidélisation

Son rôle permet d’assurer la cohérence de l’image de marque de Veloscope.

#### b) Justification de la répartition des rôles

Cette organisation est logique et efficace car elle sépare clairement les responsabilités techniques et communicationnelles, limite les doublons de tâches tout en répartissant de manière plus ou moins équitable tout le travail et permet surtout une prise de décision rapide grâce au chef de projet

La diversité des rôles est essentielle pour mener à bien un projet web intégrant à la fois des dimensions techniques, commerciales et organisationnelles.

2. Outils de communication interne

Afin d’assurer une communication fluide et un suivi efficace du projet, l’équipe Veloscope utilise plusieurs outils collaboratifs.

#### a) Outils utilisés

- Messagerie instantanée : Discord / WhatsApp / Instagram

- Partage de documents : Google Drive / OneDrive

- Dépôt de code : Git / GitHub

#### b) Apports de ces outils à la gestion du projet

Ces outils permettent une meilleure coordination de l’équipe, une communication claire et centralisée, une traçabilité des décisions et des évolutions, une réduction des erreurs et des conflits, un gain de temps dans la gestion globale du projet

Ils favorisent une organisation professionnelle, proche des pratiques en entreprise.

### 3. Gestion des réunions internes
#### a) Exemple d’une réunion interne

**Type de réunion :** Réunion de suivi de projet

**Fréquence :** Hebdomadaire

**Durée :** 45 minutes

**Participants :** Artus, Paul, Alex, Baptiste

**Objectif de la réunion :**
Faire le point sur l’avancement du projet Veloscope, identifier les difficultés éventuelles et planifier les prochaines actions.

#### b) Ordre du jour de la réunion

- Rappel des objectifs du projet (5 min)

- Avancement technique du site (Paul & Alex) (15 min)

- Point sur la communication et les contenus (Baptiste) (10 min)

- Problèmes rencontrés et solutions envisagées (10 min)

- Répartition des tâches pour la semaine suivante (5 min)

#### c) Suivi de l’avancement du projet

Pour assurer un suivi efficace, l’équipe met en place un reporting simple, un feedback collectif et une mise à jour des outils 

Cette méthode permet :

Une meilleure visibilité sur l’état d’avancement et une amélioration continue du travail d’équipe

## Partie 4 : Respect des contraintes légales et éthiques – Protection des données et RGPD

Dans le cadre de la création d’un site de vente en ligne tel que Veloscope, le respect des obligations légales et éthiques constitue un enjeu fondamental. Une plateforme e-commerce manipulant des données personnelles et financières doit garantir à ses utilisateurs un haut niveau de protection, de transparence et de sécurité. Ces éléments sont indispensables pour instaurer un climat de confiance durable entre l’entreprise, les acheteurs et les vendeurs.

Veloscope s’inscrit dans le respect du cadre réglementaire français et européen, notamment du Règlement Général sur la Protection des Données (RGPD), entré en application le 25 mai 2018, ainsi que de la loi Informatique et Libertés. Ces réglementations imposent aux entreprises de collecter uniquement les données strictement nécessaires à leur activité, d’en informer clairement les utilisateurs et d’assurer un usage responsable et sécurisé de ces informations. En tant que site de vente en ligne, Veloscope est également soumis aux obligations légales liées au commerce électronique, telles que l’information du consommateur, la présence de mentions légales, de conditions générales de vente et de conditions générales d’utilisation.

### 1) Données personnelles collectées et finalités

Conformément au principe de minimisation des données, Veloscope ne collecte que les informations strictement nécessaires au fonctionnement de la plateforme.

Données collectées :

- Nom et prénom

- Adresse email

- Informations liées au compte utilisateur (acheteur ou vendeur)

- Historique des commandes

- Données de connexion (cookies essentiels)

Aucune donnée n’est utilisée à des fins commerciales sans le consentement explicite de l’utilisateur.

### 2) Droits des utilisateurs (conformité RGPD)

Conformément au RGPD, chaque utilisateur de Veloscope dispose des droits suivants :

- Droit d’accès à ses données personnelles

- Droit de rectification en cas d’erreur

- Droit à l’effacement (droit à l’oubli)

- Droit à la limitation du traitement

- Droit d’opposition

Veloscope s’engage à traiter toute demande dans un délai raisonnable, conformément aux exigences légales.

## Conclusion générale

Ce dossier de communication a permis de mettre en évidence le rôle central de la communication dans la réussite d’un projet de vente en ligne tel que Veloscope. Au-delà des aspects techniques, la cohérence de l’identité de marque, la stratégie de communication externe et la qualité de la relation client contribuent directement à la crédibilité et à l’attractivité de la plateforme.

L’organisation interne du projet et la répartition claire des rôles au sein de l’équipe ont également démontré l’importance d’une communication interne efficace pour assurer le bon déroulement du projet. Enfin, le respect des contraintes légales et éthiques, notamment en matière de protection des données personnelles et de sécurité, s’inscrit comme un élément indispensable pour instaurer un climat de confiance avec les utilisateurs.

Ainsi, le projet Veloscope illustre la complémentarité entre communication, organisation et technique, tout en offrant une expérience pédagogique concrète et proche des réalités professionnelles.