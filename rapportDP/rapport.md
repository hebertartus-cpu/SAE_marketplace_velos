- Artus Hebert
- Paul Gloannec
- Baptiste Fenart
- Alex Blanchet


# Rapport : Implémentation de Design Patterns

## Projet : Système de gestion de vélos avec options et livraison

---

## 1. Pattern Factory (Fabrique)

### 1.1 Justification du choix

#### Pourquoi ce design pattern ?

Le pattern Factory a été choisi pour résoudre le problème de création d'objets de différents types de vélos (VTC, VTT, Vélo de Ville, Cargo) sans exposer la logique d'instanciation au code client.

**Problème identifié :**
- L'application doit gérer plusieurs catégories de vélos, chacune avec des caractéristiques spécifiques
- La logique de création dépend du champ `categorie` dans la base de données
- Le code client ne doit pas connaître les détails d'instanciation de chaque sous-classe

#### En quoi ce DP répond au problème

La méthode `fabrique()` centralise la logiqe de création et retourne automatiquement la bonne sous-classe de `ProductEntity` en fonction de la catégorie. Cela permet de :
- Encapsuler la logique de création
- Simplifier le code client qui n'a plus besoin de tester la catégorie
- Faciliter l'ajout de nouvelles catégories sans modifier le code existant

#### Avantages / Inconvénients

**Avantages :**
-  Séparation des responsabilités (création / utilisation)
-  Code plus propre et lisible
-  Point d'entrée unique pour la création d'objets

**Inconvénient :**
-  Augmentation de la complexité si trop de types différents

**Alternatives considérées :**
- **If/else dans le code client** : moins maintenable, logique dupliquée

---

### 1.2 Illustration et explication

#### Diagramme UML 

Regarder dans le dossier Images (UML_Factory.png)

**Description :**
- `ProductEntity` contient la méthode statique `fabrique(categorie: string)` qui agit comme factory
- Les sous-classes (`VTT`, `VTC`, `VeloVille`, `VeloCargo`) héritent de `ProductEntity`
- Chaque sous-classe implémente la méthode `caractéristiques()` avec des informations spécifiques
- Le `DbProductModel` utilise `ProductEntity` comme type de retour

---

### 1.3 Implémentation

#### Extraits de code pertinent

**1. Classe Factory (ProductEntity.php)**
```php
<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class ProductEntity extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [];

    public static function fabrique(string $categorie): ProductEntity
    {
        if ($categorie == "VTC") {
            return new VTC();
        } else if ($categorie == "Velo de Ville") {
            return new VeloVille();
        } else if ($categorie == "Cargo") {
            return new VeloCargo();
        } 
        return new VTT();
    }
}
```

**2. Sous-classes concrètes**

```php
// VTC.php
class VTC extends ProductEntity
{
    public function caractéristiques() : string
    {
        return "Porte-bagages arrière, suspension avant, pneus mixtes.";
    }
}

// VTT.php
class VTT extends ProductEntity
{
    public function caractéristiques() : string
    {
        return "Suspension avant renforcée, pneus larges à crampons.";
    }
}

// VeloVille.php
class VeloVille extends ProductEntity
{
    public function caractéristiques() : string
    {
        return "Porte-bagages arrière, panier avant, pneus lisses.";
    }
}

// VeloCargo.php
class VeloCargo extends ProductEntity
{
    public function caractéristiques() : string
    {
        return "Cadre allongé et renforcé, capacité de charge jusqu'à 200 kg.";
    }
}
```

**3. Utilisation dans le Model**

```php
class DbProductModel extends Model
{
    protected $returnType = \App\Entities\ProductEntity::class;
    
    public function ajouterCaracteristiques(\App\Entities\ProductEntity $product)
    {
        $categorie = $product->categorie;
        $typeProduct = \App\Entities\ProductEntity::fabrique($categorie);
        $caracteristiques = $typeProduct->caractéristiques();
        
        $product->desc = $caracteristiques . ' ' . $product->desc;
    }
}
```

#### Choix / Adaptation technique

1. **Méthode statique** : `fabrique()` est statique pour permettre son utilisation sans instanciation
2. **Type de retour** : `ProductEntity` comme interface commune garantit la compatibilité
3. **Cas par défaut** : Retourne `VTT` par défaut si la catégorie n'est pas reconnue


---

## 2. Pattern Decorator (Décorateur)

### 2.1 Justification du choix

#### Pourquoi ce design pattern ?

Le pattern Decorator a été choisi pour permettre d'ajouter dynamiquement des options (garde-boue, assurance, livraison montée) à un vélo sans modifier sa classe de base et en permettant une composition flexible d'options.

**Problème identifié :**
- Un vélo peut avoir plusieur options combinables (0 à N options)
- Chaque option modifie le prix et la description
- Les options doivent être ajoutables/retirables dynamiquement

#### En quoi ce DP répond au problème

Le Decorator permet d'envelopper un objet vélo de base dans des couches d'options. Chaque décorateur :
- Implémente la même interface que l'objet décoré
- Ajoute son comportement (prix supplémentaire, description modifiée)

#### Avantages / Inconvénients

**Avantages :**
-  Flexibilité maximale : combinaison d'option à la demande
-  Ajout/retrait d'options sans toucher au code existant

**Inconvénients :**
-  Peut créer de nombreux petits objets imbriqués
-  Complexité dans le debugging (empilement de décorateurs)
-  L'ordre d'application peut avoir de l'importance

**Alternative considérée :**
- **Sous-classes pour chaque combinaison** : trop complexe pour un problème simple

---

### 2.2 Illustration et explication

#### Diagramme UML (Conception détaillée)

Regarder dans le dossier Images (UML_Decorator.png)

**Description :**
- **Interface `Velo`** : définit les méthodes communes (`getPrix()`, `getDescription()`)
- **`VeloSimple`** : implémentation de base, enveloppe un `ProductEntity`
- **`VeloOption`** : décorateur abstrait qui contient une référence à un `Velo`
- **Décorateurs concrets** : `OptionGardeBoue`, `OptionAssurance`, `OptionLivraisonMontee`
- Chaque option ajoute son coût au prix du vélo qu'elle décore

---

### 2.3 Implémentation

#### Extraits de code pertinent

**1. Interface commune (Velo.php)**
```php
<?php

namespace App\Libraries\Pricing;

interface Velo
{
    public function getPrix(): float;
    public function getDescription(): string;
}
```

**2. Composant de base (VeloSimple.php)**
```php
<?php

namespace App\Libraries\Pricing;

use App\Entities\ProductEntity;

class VeloSimple implements Velo
{
    private ProductEntity $produit;

    public function __construct(ProductEntity $produit)
    {
        $this->produit = $produit;
    }

    public function getPrix(): float
    {
        $prix = $this->produit->prix ?? 500;
        return (float) $prix;
    }

    public function getDescription(): string
    {
        return (string) ($this->produit->desc ?? 'Vélo simple');
    }
}
```

**3. Décorateur abstrait (VeloOption.php)**
```php
<?php

namespace App\Libraries\Pricing;

abstract class VeloOption implements Velo
{
    protected Velo $velo;

    public function __construct(Velo $velo)
    {
        $this->velo = $velo;
    }

    public function getDescription(): string
    {
        return $this->velo->getDescription();
    }
}
```

**4. Décorateurs concrets**

```php
// OptionGardeBoue.php
class OptionGardeBoue extends VeloOption
{
    public function getPrix(): float
    {
        return $this->velo->getPrix() + 10.0;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . ' + garde-boue';
    }
}

// OptionAssurance.php
class OptionAssurance extends VeloOption
{
    public function getPrix(): float
    {
        return $this->velo->getPrix() + 50.0;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . ' + assurance';
    }
}

// OptionLivraisonMontee.php
class OptionLivraisonMontee extends VeloOption
{
    public function getPrix(): float
    {
        return $this->velo->getPrix() + 30.0;
    }

    public function getDescription(): string
    {
        return parent::getDescription() . ' + livraison montée';
    }
}
```

**5. Utilisation dans le contrôleur**

```php
// Exemple d'utilisation
$produit = $productModel->find($id);

// Vélo de base
$velo = new VeloSimple($produit);

// Ajout d'options (composition dynamique)
if ($wantsGardeBoue) {
    $velo = new OptionGardeBoue($velo);
}
if ($wantsAssurance) {
    $velo = new OptionAssurance($velo);
}
if ($wantsLivraisonMontee) {
    $velo = new OptionLivraisonMontee($velo);
}

// Récupération du prix final et description
$prixTotal = $velo->getPrix();           // 500 + 10 + 50 + 30 = 590€
$description = $velo->getDescription();  // "Vélo simple + garde-boue + assurance + livraison montée"
```

#### Choix / Adaptation technique

1. **Composition** : chaque décorateur contient une référence au vélo décoré
2. **Méthodes déléguées** : `getDescription()` dans `VeloOption` délègue au composant enveloppé
3. **Prix additifs** : chaque option ajoute son coût au prix précédent

---

## 3. Pattern Strategy (Stratégie)

### 3.1 Justification du choix

#### Pourquoi ce design pattern ?

Le pattern Strategy a été choisi pour gérer différentes méthodes de calcul des frais de livraison (Standard, Express, Point Relais) et permettre leur sélection à l'exécution sans modifier tout le code.

**Problème identifié :**
- Plusieurs mode de livraison avec des tarifs différents
- Le mode de livraison est choisi par l'utilisateur au moment de la commande
- La logique de calcul varie selon le mode (livraison express, point relais, etc.)
- Un if/else géant dans le code client ne serait pas propre 

#### En quoi ce DP répond au problème

Le pattern Strategy encapsule chaque algorithme de calcul dans une classe distincte implémentant une interface commune. Un contexte (`ShippingContext`) permet de :
- Sélectionner dynamiquement la strategie à utiliser
- Isoler la logique de calcul de chaque mode de livraisons
- Ajouter facilement de nouveaux modes sans toucher au code existant

#### Avantages / Inconvénients

**Avantages :**
-  Séparation claire des algorithmes de calcul
-  Facilite l'ajout de nouveaux modes de livraisons
-  Testabilité : chaque stratégie peut être testée indépendamment

**Inconvénients :**
-  Augmente le nombre de classes

**Alternatives considérées :**
- **Pattern Command** : trop complexe pour ce besoin simple

---

### 3.2 Illustration et explication

#### Diagramme UML (Conception détaillée)

Regarder dans le dossier Images (UML_Strategy.png)

**Description :**
- **Interface `CalculFraisLivraison`** : définit le contrat `calculer(produit, quantite)`
- **Stratégies concrètes** : `LivraisonStandard`, `LivraisonExpress`, `LivraisonPointRelais`
- **Context `ShippingContext`** : maintient une référence à la stratégie active et délègue le calcul
- Le client configure le contexte avec la stratégie souhaitee, puis appelle `calculerFrais()`

---

### 3.3 Implémentation

#### Extraits de code pertinent

**1. Interface Strategy (CalculFraisLivraison.php)**
```php
<?php

namespace App\Libraries\Shipping;

use App\Entities\ProductEntity;

interface CalculFraisLivraison
{
    public function calculer(ProductEntity $produit, int $quantite): float;
}
```

**2. Context (ShippingContext.php)**
```php
<?php

namespace App\Libraries\Shipping;

use App\Entities\ProductEntity;

class ShippingContext
{
    private CalculFraisLivraison $strategie;

    public function __construct(CalculFraisLivraison $strategie)
    {
        $this->strategie = $strategie;
    }

    public function setStrategie(CalculFraisLivraison $strategie): void
    {
        $this->strategie = $strategie;
    }

    public function calculerFrais(ProductEntity $produit, int $quantite): float
    {
        return $this->strategie->calculer($produit, $quantite);
    }
}
```

**3. Stratégies concrètes**

```php
// LivraisonStandard.php
class LivraisonStandard implements CalculFraisLivraison
{
    public function calculer(ProductEntity $produit, int $quantite): float
    {
        $base = 4.99;
        return $base;
    }
}

// LivraisonExpress.php
class LivraisonExpress implements CalculFraisLivraison
{
    public function calculer(ProductEntity $produit, int $quantite): float
    {
        $base = 12.99;
        return $base;
    }
}

// LivraisonPointRelais.php
class LivraisonPointRelais implements CalculFraisLivraison
{
    public function calculer(ProductEntity $produit, int $quantite): float
    {
        $base = 2.99;
        return $base;
    }
}
```

**4. Utilisation dans le contrôleur**

```php
// Exemple d'utilisation dans Product Controller
public function achatConfirme()
{
    $produit = $productModel->find($id);
    $quantite = $this->request->getPost('quantite');
    $modeLivraison = $this->request->getPost('livraison'); // 'standard', 'express', 'relais'
    
    // Sélection de la stratégie selon le choix utilisateur
    switch ($modeLivraison) {
        case 'express':
            $strategie = new LivraisonExpress();
            break;
        case 'relais':
            $strategie = new LivraisonPointRelais();
            break;
        default:
            $strategie = new LivraisonStandard();
    }
    
    // Utilisation du contexte
    $shippingContext = new ShippingContext($strategie);
    $fraisLivraison = $shippingContext->calculerFrais($produit, $quantite);
    
    $prixTotal = ($produit->prix * $quantite) + $fraisLivraison;
    
    // Suite du traitement...
}
```

#### Choix / Adaptation technique

**Choix techniques :**
1. **Interface** : garantit que toutes les stratégies implémentent `calculer()`
2. **Calcul paramétré** : `calculer()` prend en paramètres le produit et la quantité pour plus de flexibilité

---

## Conclusion

### Synthèse de l'architecture

Ces trois design patterns travaillent ensemble pour créer une architecture flexible :

1. **Factory** : Crée les bonnes entités de vélos selon leur catégorie
2. **Decorator** : Permet d'ajouter dynamiquement des options au vélo
3. **Strategy** : Gère les différents modes de calcul des frais de livraison

### Bénéfices

-  **Maintenabilité** : chaque responsabilité est isolée dans sa propre classe
-  **Extensibilité** : ajout de nouveaux types/options/modes sans casser l'existant
-  **Testabilité** : chaque composant peut être testé indépendamment
-  **Lisibilité** : le code est clair et expressif

### Points d'amélioration possibles

- Ajouter une couche de validation des données
- Créer des tests unitaires pour chaque pattern
- Mettre en place un système de configuration pour les tarifs

