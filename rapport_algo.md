# Rapport de Validation de l'Application - Système de Vente de Vélos

- Alex Blanchet
- Baptiste Fenart
- Paul Gloannec
- Artus Hebert

**Groupe_4_05**

**Type de projet:** Application Web E-commerce de Vente de Vélos

---

## 1. Introduction et Contexte

Cette application est une marketplace permettant la gestion et la vente de vélos en ligne. Elle implémente un système complet de gestion des utilisateurs (clients et vendeurs), des produits (avec différentes catégories de vélos), et des commandes.

### Architecture générale
- **Pattern MVC** : Modèle-Vue-Contrôleur respecté
- **Design Patterns** : Factory Pattern, Strategy Pattern, Decorator Pattern
- **Base de données** : 3 tables principales (users, products, commandes)

---

## 2. Fonctionnalités Implémentées

### 2.1 Authentification et Gestion des Utilisateurs

#### Fonctionnalité 1 : Inscription de nouvel utilisateur

**Description:** Permet à une personne de créer un nouveau compte utilisateur en fournissant des informations de base.

**Préconditions:**
- L'utilisateur doit accéder à la page d'inscription
- L'adresse email doit être valide et unique (pas déjà utilisée dans la base de données)
- Le mot de passe et sa confirmation doivent être identiques
- Les champs obligatoires (nom, prénom, mail, mot de passe) ne doivent pas être vides

**Résultats attendus:**
L'utilisateur est enregistré dans la base de données avec le rôle par défaut "client"
Une session est créée automatiquement après l'inscription
L'utilisateur est redirigé vers la page d'accueil

**Gestion des erreurs:**
- **Erreur 'mdp'** : Les mots de passe ne correspondent pas
- **Erreur 'mail'** : L'email est déjà utilisé
- **Erreur 'mailInvalide'** : Le format de l'email n'est pas valide

**Assertions et validations:**

Dans le contrôleur `Inscription.php`.

```php
// Validation du format email (ligne ~33)
$rules = [
    'mail' => 'required|valid_email'
];

if (!$this->validate($rules)) {
    return $this->index('mailInvalide');
}

// Vérification de l'unicité de l'email (ligne ~42)
if (!empty($dbUserModel->where('mail', $mail)->findAll())) {
    return $this->index('mail');
}

// Vérification de la correspondance des mots de passe (ligne ~38)
if ($mdp != $confirmMdp) {
    return $this->index('mdp');
}
```

**Cas d'usage:**
1. Utilisateur clique sur "Créer un compte"
2. Remplit le formulaire avec nom, prénom, email, mot de passe
3. Le système valide les données
4. L'utilisateur est inscrit et connecté automatiquement

---

#### Fonctionnalité 2 : Connexion d'utilisateur existant

**Description:** Permet à un utilisateur inscrit de se connecter à son compte.

**Préconditions:**
- L'utilisateur doit être inscrit dans la base de données
- Le mail et le mot de passe doivent correspondre exactement
- L'email doit exister dans la base de données

**Résultats attendus:**
L'utilisateur est authentifié et une session est créée
Les informations utilisateur sont stockées en session (id, nom, prénom, mail, rôle)
L'utilisateur est redirigé vers la page d'accueil
Le système reconnaît l'utilisateur pour les achats et modifications prochaines.

**Gestion des erreurs:**
- **Erreur 'true'** : Email introuvable ou mot de passe incorrect

**Assertions et validations:**

Dans le contrôleur `Connexion.php`.

```php
// Vérification de l'existence de l'utilisateur (ligne ~29)
$user = $dbUserModel->where('mail', $mail)->first();

if ($user == null) {
    return $this->index(true);  // Email non trouvé
}

// Vérification du mot de passe (ligne ~35)
if ($user->mdp != $password) {
    return $this->index(true);  // Mot de passe incorrect
}

// Initialisation de la session (lignes ~41)
$session->set('id', $user->id);
$session->set('nom', $user->nom);
$session->set('prenom', $user->prenom);
$session->set('mail', $mail);
$session->set('role', $user->role);
```

**Cas d'usage:**
1. Utilisateur entre son email et mot de passe
2. Le système vérifie les identifiants
3. Si corrects, l'utilisateur est connecté et ses données sont en session

---

#### Fonctionnalité 3 : Modification des informations utilisateur

**Description:** Permet à un utilisateur connecté de modifier son profil (nom, prénom, email, mot de passe).

**Préconditions:**
- L'utilisateur doit être connecté
- Le nom, prénom et email ne doivent pas être vides
- Si modification du mot de passe : l'ancien mot de passe doit être correct
- Les nouveaux mots de passe doivent correspondre

**Résultats attendus:**
Les informations sont mises à jour dans la base de données.
La session est mise à jour avec les nouvelles données.
L'utilisateur reçoit une confirmation de succès ou d'erreur.

**Gestion des erreurs:**
- **Erreur 'incomplet'** : Champs obligatoires vides
- **Erreur 'mdp'** : L'ancien mot de passe ne correspond pas
- **Erreur 'confirm'** : Les nouveaux mots de passe ne correspondent pas
- **Erreur 'ok'** : Modification réussie

**Assertions et validations:**

Dans le contrôleur `ModifInfos.php`.

```php
// Validation des champs obligatoires (ligne ~35)
if ($nv_mail == "" || $nom == "" || $prenom == "") {
    return redirect()->to(base_url('ModifInfos/index/incomplet'));
}

// Vérification de l'ancien mot de passe si modification (ligne ~48)
if ($ancien_mdp != $user->mdp) {
    return redirect()->to(base_url('ModifInfos/index/mdp'));
}

// Vérification de la correspondance des nouveaux mots de passe (ligne ~51)
if ($nv_mdp != $confirm_mdp) {
    return redirect()->to(base_url('ModifInfos/index/confirm'));
}

// Mise à jour en base de données (ligne ~58)
$dbUser->update($user->id, $user);

// Mise à jour de la session (lignes ~62)
session()->set('nom', $user->nom);
session()->set('prenom', $user->prenom);
session()->set('mail', $user->mail);
session()->set('role', $user->role);
```

---

#### Fonctionnalité 4 : Déconnexion d'utilisateur

**Description:** Permet à un utilisateur connecté de se déconnecter.

**Préconditions:**
- L'utilisateur doit être connecté

**Résultats attendus:**
La session est détruite.
Toutes les données de session sont supprimées.
L'utilisateur est redirigé vers la page d'accueil.
L'utilisateur n'a plus accès aux pages protégées.

**Assertion:**

Dans le contrôleur `Connexion.php`.

```php
// Destruction de la session (ligne ~60)
$session->destroy();
```

---

### 2.2 Gestion des Produits

#### Fonctionnalité 5 : Affichage du catalogue de produits

**Description:** Affiche la liste complète des vélos disponibles à la vente avec leur catégorie, prix et description.

**Préconditions:**
- La base de données doit contenir des produits
- Les produits doivent avoir au minimum : id, nom, prix, catégorie, description

**Résultats attendus:**
Tous les produits disponibles sont affichés.
Les catégories sont identifiées (VTC, Vélo de Ville, Cargo, VTT).
Le système récupère automatiquement les caractéristiques spécifiques à chaque type de vélo.

**Pattern utilisé:** Factory Pattern

**Code pertinent:**

Dans le contrôleur `Home.php`.

```php
// Récupération de tous les produits (ligne ~18)
if ($products === null) {
    $data['products'] = $productModel->findAll();
}

// Utilisation du Factory Pattern pour ajouter les caractéristiques (DbProductModel.php)
public function ajouterCaracteristiques(\App\Entities\ProductEntity $product)
{
    $categorie = $product->categorie;
    $typeProduct = \App\Entities\ProductEntity::fabrique($categorie);
    $caracteristiques = $typeProduct->caractéristiques();
    $product->desc = $caracteristiques . ' ' . $product->desc;
}
```

---

#### Fonctionnalité 6 : Recherche et filtrage des produits

**Description:** Permet aux utilisateurs de rechercher des produits par mot-clé et/ou de filtrer par catégorie.

**Préconditions:**
- L'utilisateur accède à la page d'accueil
- Au moins un critère de recherche est fourni (mot-clé ou catégorie)

**Résultats attendus:**
Les résultats de recherche correspondent au mot-clé saisi.
Le filtrage par catégorie fonctionne correctement.
Les résultats peuvent être triés (prix croissant/décroissant, alphabétique).
La session conserve les critères de recherche pour la navigation.

**Gestion des erreurs:**
- Aucun résultat trouvé : affiche le catalogue complet
- Catégorie invalide : ignore le filtre et affiche tous les produits

**Assertions et validations:**

Dans le contrôleur `Home.php`.

```php
// Recherche par mot-clé (ligne ~38)
if ($keyword != NULL) {
    session()->set('keyword', $keyword);
    $products = $productModel->searchbar($keyword);
}

// Filtrage par catégorie (lignes ~47)
if ($selectedCategorie != NULL and $selectedCategorie != "tout" and $selectedCategorie != "") {
    session()->set('selectedCategorie', $selectedCategorie);
    foreach ($products as $product) {
        if ($product->categorie == $selectedCategorie) {
            $temp_products[] = $product;
        }
    }
    $products = $temp_products;
}

// Tri des résultats (lignes ~66)
if ($tri != NULL) {
    // Implémentation du tri avec algorithme de sélection
    for($i = 0; $i < count($products); $i++) {
        for ($j = $i + 1; $j < count($products); $j++) {
            if ($this->comp($products[$j], $products[$mini], $tri)) {
                $mini = $j;
            }
        }
        // Échange des éléments
    }
}
```

**Cas d'usage:**
1. Utilisateur tape "VTT" dans la barre de recherche
2. Le système recherche dans nom, description et catégorie
3. Les résultats sont affichés et peuvent être filtrés par catégorie
4. L'utilisateur peut trier par prix ou ordre alphabétique

---

#### Fonctionnalité 7 : Affichage des détails d'un produit

**Description:** Affiche les détails complets d'un produit spécifique incluant prix, description et stock.

**Préconditions:**
- L'ID du produit doit être valide
- Le produit doit exister dans la base de données
- L'ID doit être un nombre entier

**Résultats attendus:**
Les informations du produit sont affichées complètement.
L'ID du produit actuel est sauvegardé en session pour l'achat.
Les produits similaires ou sont affichés.

**Assertion:**

Dans le contrôleur `Product.php`.

```php
// Sauvegarde de l'ID produit en session (ligne ~27)
session()->set("currentProductId", $id);

// Récupération sécurisée du produit (ligne ~25)
$data['product'] = $productModel->find($id);
```

---

### 2.3 Gestion des Commandes

#### Fonctionnalité 8 : Achat d'un produit - Étape 1 (Confirmation et options)

**Description:** Permet à un utilisateur connecté de commander un produit et de choisir les options (garde-boue, assurance, livraison montée) et le mode de livraison.

**Préconditions:**
- L'utilisateur doit être connecté (sinon redirection vers Connexion)
- L'ID du produit doit être en session (défini par l'affichage des détails)
- L'utilisateur doit spécifier une quantité (défaut: 1)

**Résultats attendus:**
Le panier présenté avec prix total (produit + options + frais de livraison).
Les différents modes de livraison sont disponibles (standard, express, point relais).
Les options peuvent être sélectionnées (garde-boue: 10€, assurance: 50€, livraison montée: 30€).
La commande temporaire est stockée en session.

**Design Pattern:** Strategy Pattern (pour les modes de livraison) + Decorator Pattern (pour les options)

**Assertions et validations:**

Dans le contrôleur `Product.php`.

```php
// Vérification de l'authentification (ligne ~69)
if (session()->get("id") == null) {
    return redirect()->to(base_url('Connexion'));
}

// Calcul des frais de livraison avec Strategy Pattern (lignes ~84)
$context = new ShippingContext(new LivraisonStandard());
$frais = $context->calculerFrais($product, (int) $commande->quantite);

// Sauvegarde de la commande en session (ligne ~49)
session()->set('current_commande', $commande);

// Calcul du total (ligne ~56)
$data['total'] = ($product->prix * (int) $commande->quantite) + $frais;
```

**Modes de livraison disponibles:**
```php
// ligne ~63
$data['livraisonModes'] = [
    'standard' => 4.99,      // Standard
    'express' => 12.99,      // Express
    'point_relais' => 2.99,  // Point relais
];
```

**Options disponibles:**
```php
// ligne ~57
$data['options'] = [
    'gardeboue' => 10,                // Garde-boue du vélo
    'assurance' => 50,              // Assurance transport
    'livraison_montee' => 30,       // Livraison et montage
];
```

---

#### Fonctionnalité 9 : Achat d'un produit - Étape 2 (Confirmation finale)

**Description:** Valide et finalise la commande en mettant à jour la base de données et en appliquant les options sélectionnées.

**Préconditions:**
- La commande doit être en session (de l'étape 1)
- L'utilisateur doit avoir cliqué sur "Confirmer l'achat"
- Le mode de livraison doit être valide (standard/express/point_relais)
- L'utilisateur doit être connecté

**Résultats attendus:**
La commande est insérée dans la base de données.
Le stock du produit est décrémenté de la quantité commandée.
Les options sélectionnées sont appliquées avec leurs prix respectifs.
La commande apparaît dans le dashboard de l'utilisateur.
La session de commande est effacée.

**Assertions et validations:**

Dans le contrôleur `Product.php`.

```php
// Récupération de la commande temporaire (ligne ~78)
$commande = session()->get("current_commande");

// Changement de la stratégie de livraison selon le mode choisi (lignes ~83)
$mode = $this->request->getPost('mode_livraison') ?? 'standard';
$context = new ShippingContext(new LivraisonStandard());
if ($mode === 'express') {
    $context->setStrategie(new LivraisonExpress());
} elseif ($mode === 'point_relais') {
    $context->setStrategie(new LivraisonPointRelais());
}

// Application des options avec le Decorator Pattern
if ($this->request->getPost('gardeboue')) {
    $velo = new OptionGravage($velo);  // Ajoute 10€
}
if ($this->request->getPost('assurance')) {
    $velo = new OptionAssurance($velo);  // Ajoute 50€
}
if ($this->request->getPost('livraison_montee')) {
    $velo = new OptionLivraisonMontee($velo);	// Ajoute 30€
}
```

---

#### Fonctionnalité 10 : Visualisation du dashboard utilisateur

**Description:** Affiche à l'utilisateur connecté son profil, ses commandes passées et les détails des produits achetés.

**Préconditions:**
- L'utilisateur doit être connecté (session active)
- L'utilisateur doit avoir passé des commandes (optionnel)
- Les rôles spécifiques (vendeur/client/admin) déterminent les informations affichées

**Résultats attendus:**
✓ Les informations personnelles de l'utilisateur sont affichées
✓ Toutes les commandes de l'utilisateur sont listées
✓ Pour chaque commande, les détails du produit et du vendeur sont affichés
✓ Les vendeurs voient les produits qu'ils ont mis en vente

**Gestion des erreurs:**
- Si non authentifié : redirection vers la page d'accueil
- Si aucune commande : affichage d'un message approprié

**Assertions et validations:**

```php
// Vérification de la connexion (lignes ~12-18)
$role = session()->get('role');

if (!isset($role)) {
    return redirect()->to(base_url('public/Home'));
}

// Récupération des commandes de l'utilisateur (ligne ~30)
$user = $dbUser->where('mail', session()->get('mail'))->first();
$commandes = $dbCommandes->where('client',$user->id)->findAll();

// Enrichissement des données pour chaque commande (lignes ~33-42)
foreach ($commandes as $commande) {
    $produit = $dbProduits->where('id', $commande->produit)->first();
    
    if ($produit) {
        $vendeur = $dbUser->where('id', $produit->vendeur)->first();
        $produits[] = array(
            'produit' => $produit, 
            'vendeur' => $vendeur, 
            'commande' => $commande
        );
    }
}
```

**Cas d'usage pour un client:**
1. Utilisateur se connecte
2. Accède au dashboard
3. Voit ses informations personnelles
4. Voit l'historique de ses commandes avec tous les détails

**Cas d'usage pour un vendeur:**
1. Vendeur se connecte
2. Accède au dashboard
3. Voit ses produits en vente
4. Voit ses commandes reçues

**Cas d'usage pour un admin:**
1. Admin se connecte
2. Accède au dashboard
3. Peut voir la liste des utilisateurs

---

### 2.4 Ajout de Produits par les Vendeurs

#### Fonctionnalité 11 : Ajout d'un nouveau produit

**Description:** Permet à un vendeur de publier un nouveau produit à la vente.

**Préconditions:**
- L'utilisateur doit être connecté avec le rôle "vendeur"
- Tous les champs obligatoires doivent être remplis (nom, prix, catégorie, description)
- La catégorie doit être valide (VTC, Vélo de Ville, Cargo, VTT)
- Le prix doit être un nombre positif

**Résultats attendus:**
Le produit est ajouté à la base de données.
L'ID du vendeur est associé au produit.
Les caractéristiques spécifiques à la catégorie sont ajoutées automatiquement.
Le produit apparaît immédiatement dans le catalogue.

**Assertions et validations:**

Dans le contrôleur `AjoutProd`.

```php
// Vérification du vendeur (ligne ~20)
$id = session()->get('id');

// Création de l'entité produit (ligne ~55)
$nvProduit = new \App\Entities\ProductEntity();

$nvProduit->nom = $nom;
$nvProduit->prix = $prix;
$nvProduit->stock = $stock;
$nvProduit->categorie = $categorie;
$nvProduit->desc = $desc;
$nvProduit->vendeur = $id;

// Ajout automatique des caractéristiques selon la catégorie (ligne ~64)
$dbProductModel->ajouterCaracteristiques($nvProduit);

// Sauvegarde en base de données (ligne ~66)
$productId = $dbProductModel->insert($nvProduit);
```

---



## 3. Jeux de Teste et Cas de Validation

### 3.1 Test Inscription - Cas Positif

**Cas:** Création d'un compte utilisateur valide

**Données d'entrée:**
```
nom: Dupont
prenom: Jean,
mail: jean.dupont@email.com,
mdp: SecurePass123,
confirmMdp: SecurePass123
```

**Étapes:**
1. Accéder à /Inscription
2. Remplir le formulaire
3. Soumettre

**Résultat attendu:** SUCCÈS
- Utilisateur créé en base de données
- Rôle "client" assigné par défaut
- Session créée automatiquement
- Redirection vers la page d'accueil

**Assertion dans le code:**

Dans le contrôleur `Inscription.php`.

```php
$nvUser->role = "client";  // Rôle par défaut (ligne ~58)
$dbUserModel->insert($nvUser);  // Insertion en BD (ligne ~62)
session()->set('id', $user->id);  // Session créée (ligne ~64)
```

---

### 3.2 Test Inscription - Cas Négatif 1 (Email invalide)

**Cas:** Tentative d'inscription avec un email au format invalide

**Données d'entrée:**
```
mail: jean.dupont@invalid  (format invalide)
```

**Résultat attendu:** ERREUR 'mailInvalide'
- L'utilisateur reste sur la page d'inscription
- Un message d'erreur est affiché
- Aucun enregistrement en base

**Assertion:**

Dans le contrôleur `Inscription.php`.

```php
$rules = [
    'mail' => 'required|valid_email'
];
if (!$this->validate($rules)) {
    return $this->index('mailInvalide');
}
```

---

### 3.3 Test Inscription - Cas Négatif 2 (Email dupliqué)

**Cas:** Tentative d'inscription avec un email déjà utilisé

**Précondition:** jean.dupont@email.com existe déjà en BD

**Données d'entrée:**
```
mail: jean.dupont@email.com  (existe déjà)
```

**Résultat attendu:** ERREUR 'mail'
- Aucune création de compte
- Suggestion de connexion ou récupération de mot de passe

**Assertion:**

Dans le contrôleur `Inscription.php`.

```php
if (!empty($dbUserModel->where('mail', $mail)->findAll())) {
    return $this->index('mail');
}
```

---

### 3.4 Test Inscription - Cas Négatif 3 (Mots de passe non-concordants)

**Cas:** Les mots de passe ne correspondent pas

**Données d'entrée:**
```
mdp: SecurePass123
confirmMdp: SecurePass124  (différent)
```

**Résultat attendu:** ERREUR 'mdp'

**Assertion:**

Dans le contrôleur `Inscription.php`.

```php
if ($mdp != $confirmMdp) {
    return $this->index('mdp');
}
```

---

### 3.5 Test Connexion - Cas Positif

**Cas:** Connexion avec identifiants corrects

**Précondition:** Utilisateur jean.dupont@email.com existe avec mdp "SecurePass123"

**Données d'entrée:**
```
mail: jean.dupont@email.com
password: SecurePass123
```

**Résultat attendu:** SUCCÈS
- Utilisateur authentifié
- Session contient: id, nom, prenom, mail, role
- Redirection vers /

**Assertions:**

Dans le contrôleur `Connexion.php`.

```php
session()->set('id', $user->id);
session()->set('mail', $mail);
session()->set('role', $user->role);
```

---

### 3.6 Test Connexion - Cas Négatif 1 (Email inexistant)

**Cas:** Tentative de connexion avec un email non inscrit

**Données d'entrée:**
```
mail: inexistant@email.com
password: AnyPassword
```

**Résultat attendu:** ERREUR
- Connexion échouée
- Message d'erreur générique

**Assertion:**

Dans le contrôleur `Connexion.php`.

```php
$user = $dbUserModel->where('mail', $mail)->first();
if ($user == null) {
    return $this->index(true);
}
```

---

### 3.7 Test Connexion - Cas Négatif 2 (Mot de passe incorrect)

**Cas:** Connexion avec mot de passe erroné

**Données d'entrée:**
```
mail: jean.dupont@email.com
password: WrongPassword
```

**Résultat attendu:** ERREUR
- Connexion échouée

**Assertion:**

Dans le contrôleur `Connexion.php`.

```php
if ($user->mdp != $password) {
    return $this->index(true);
}
```

---

### 3.8 Test Achat de Produit - Cas Positif

**Cas:** Achat complet avec options et livraison

**Préconditions:**
- Utilisateur connecté (id: 5, nom: Jean Dupont)
- Produit existe (id: 10, nom: "VTT Trail", prix: 1200€)
- Quantité: 2
- Mode de livraison: Express
- Options: Assurance + Garde-boue

**Étapes:**
1. Consulter le détail du produit
2. Cliquer "Acheter"
3. Sélectionner quantité (2), options et mode de livraison
4. Confirmer l'achat

**Calcul du total:**
```
Prix produits: 1200 × 2 = 2400€
Frais livraison Express: 12.99€
Garde-boue: 10€
Assurance: 50€
TOTAL: 2482.99€
```

**Résultat attendu:** SUCCÈS
- Commande insérée en BD avec tous les détails
- Stock décrémenté (VTT Trail: 10 → 8)
- Commande visible au dashboard
- Confirmation d'achat affichée

**Assertions:**

Dans le contrôleur `Product.php`.

```php
// Sauvegarde de la commande
$commandeModel->save($commande);
// Décrémentation du stock
$product->stock -= $commande->quantite;
$productModel->update($product->id, $product);
// Vérification en session
session()->get("id") != null  // Utilisateur connecté
session()->get("current_commande")  // Commande en session
```

---

### 3.9 Test Achat - Cas Négatif 1 (Utilisateur non connecté)

**Cas:** Tentative d'achat sans authentification

**Résultat attendu:** ERREUR - Redirection vers Connexion

**Assertion:**

Dans le contrôleur `Product.php`.

```php
if (session()->get("id") == null) {
    return redirect()->to(base_url('public/Connexion'));
}
```

---

### 3.10 Test Recherche et Filtrage

**Cas 1:** Recherche par mot-clé

**Données d'entrée:**
```
keyword: "VTT"
```

**Résultat attendu:**
- Produits contenant "VTT" dans nom, description ou catégorie
- Session conserve le mot-clé

**Assertion:**

Dans le contrôleur `Home.php`.

```php
$products = $productModel->searchbar($keyword);
session()->set('keyword', $keyword);
```

**Cas 2:** Filtrage par catégorie

**Données d'entrée:**
```
categorie: "Cargo"
```

**Résultat attendu:**
- Seuls les vélos Cargo sont affichés

**Assertion:**

```php
if ($product->categorie == $selectedCategorie) {
    $temp_products[] = $product;
}
```

**Cas 3:** Tri par prix

**Données d'entrée:**
```
tri: "prix_asc"  ou "prix_desc"
```

**Résultat attendu:**
- Produits triés par prix croissant/décroissant

---

### 3.11 Test Modification de Profil

**Cas:** Utilisateur modifie son nom et email

**Précondition:** Utilisateur connecté avec:
```
mail: jean.dupont@email.com
nom: Dupont
prenom: Jean
mdp: SecurePass123
```

**Données d'entrée:**
```
mail: jean.dupont2@email.com (nouveau)
nom: Dupont-Martin (nouveau)
prenom: Jean
ancien_mdp: SecurePass123 (correct)
nv_mdp: (vide - pas de changement)
```

**Résultat attendu:** SUCCÈS
- Profil mis à jour en BD
- Session mise à jour
- Confirmation affichée

**Assertions:**

Dans le contrôleur `ModifInfos.php`.

```php
if ($nv_mail == "" || $nom == "" || $prenom == "") {
    return error;  // Validation
}

$dbUser->update($user->id, $user);  // Mise à jour

session()->set('mail', $user->mail);  // Session actualisée
session()->set('nom', $user->nom);
```

---

### 3.12 Test Modification de Profil - Cas Négatif 1 (Ancien mot de passe incorrect)

**Cas:** Tentative de changement de mot de passe avec ancien mot de passe erroné

**Données d'entrée:**
```
ancien_mdp: WrongPassword (incorrect)
nv_mdp: NewPass123
```

**Résultat attendu:** ERREUR 'mdp'

**Assertion:**

Dans le contrôleur `ModifInfos.php`.

```php
if ($ancien_mdp != $user->mdp) {
    return redirect()->to(base_url('public/Dashboard/index/mdp'));
}
```

---

### 3.13 Test Modification de Profil - Cas Négatif 2 (Mots de passe non-concordants)

**Cas:** Nouveaux mots de passe différents

**Données d'entrée:**
```
nv_mdp: NewPass123
confirm_mdp: NewPass124
```

**Résultat attendu:** ERREUR 'confirm'

---

## 4. Performance, Coûts Temps/Mémoire et Dimensionnement

### 4.1 Efficacité des données et normalisation
- **Modèle logique 3NF** : tables `user`, `product`, `commandes` sans redondance majeure (séparation utilisateurs/produits/commandes, clés étrangères simples). Pas de champs multivalués ni dépendances transitives observées.
- **Intégrité référentielle** : les modèles `app/Models/DbProductModel.php` et `app/Models/DbCommandeModel.php` s’appuient sur des clés primaires/étrangères; CodeIgniter produit des requêtes préparées limitant les scans inutiles.
- **Requêtes ciblées** : usage de `where()->first()` ou `find()` dans `app/Controllers/Product.php` et `app/Controllers/Dashboard.php` pour limiter le volume retourné.

### 4.2 Points susceptibles de consommer temps/mémoire
- **Tri manuel O(n²)** dans `app/Controllers/Home.php` : acceptable pour petits catalogues mais peut prendre du temps pour de plus grands volumes.
- **Boucle commandes, produits, vendeurs** dans `app/Controllers/Dashboard.php` : aujourd’hui 3 requêtes par commande; risque de N+1 si le volume augmente.
- **Images produits** : risques de latence si fichiers lourds.
- **Session** : stockage léger (id, rôle, nom). Éviter d’y placer des listes volumineuses.

### 4.3 Stratégies de montée en charge
- **Scénarios** : pics de trafic (soldes, lancements), beaucoup de recherches/filtrages, vagues d’achats simultanés, consultations massives du dashboard.
- **Solutions application** :
    - Externaliser les tris/filtrages vers SQL (`ORDER BY`, `LIKE`, index dédiés) pour éviter le tri PHP.
    - Regrouper les accès avec un batch (jointures) dans le dashboard pour supprimer le N+1.

### 4.4 Plan de dimensionnement (application et données)
- **Données estimatives** :
    - Produit : environ 1–2 Ko/ligne (nom, desc courte, prix, cat, vendeur) -> 50k produits ≈ 100 Mo.
    - Commande : environ 0.5–1 Ko/ligne -> 1M commandes ≈ 0.5–1 Go.
    - Utilisateur : environ 0.3 Ko/ligne → 200k comptes ≈ 60 Mo.
    - Assets images : stockés hors base, 200–400 Ko/image optimisée.
- **Capacité DB** : une instance 20–50 Go suffit pour plusieurs millions de commandes.

### 4.5 Organisation déploiement et SGBD
- **Le code (PHP/CI4)** : Installé sur un serveur dédié qui ne stocke aucun fichier local (stateless). Cela permet d'ajouter d'autres serveurs facilement si le trafic augmente.
- **La base de données (SGBD)** : Hébergée sur un service spécialisé et géré par l'hébergeur pour garantir les sauvegardes et la stabilité.
- **Fichiers et Images** : Stockés sur un espace externe (stockage objet) et distribués par un CDN (un réseau qui livre les images depuis le serveur le plus proche de l'utilisateur).

### 4.6 Impact de l’hébergement sur les temps de réponse
- **Latence réseau** : chaque 50 ms ajoutés entre app et DB se répercute sur toutes les requêtes (sensible aux pages avec multiples requêtes, ex. dashboard). D’où l’intérêt des joins et de la réduction N+1.
- **CDN** : rapproche les images statiques des utilisateurs, réduit la latence perçue côté front.

___
*Utilisation de Gemini 3 sur le Plan de dimensionnement.



