<?php

namespace App\Controllers;

use App\Models\DbCommandeModel;
use App\Models\DbProductModel;
use App\Models\DbUserModel;
use CodeIgniter\Database\Exceptions\DataException;

class Dashboard extends BaseController
{
    function index($error = null) {
        $role = session()->get('role');
        
        if (!isset($role)) {

            return redirect()->to(base_url('public/Home'));

        } elseif ($role == 'vendeur') {

            $productModel = new DbProductModel();
            $productsVendeur = $productModel->where('vendeur', session()->get('id'))->findAll();
            $data['productsVendeur'] = $productsVendeur;
        }

        $dbCommandes = new DbCommandeModel();
        $dbUser = new DbUserModel();
        $dbProduits = new DbProductModel();

        $user = $dbUser->where('mail', session()->get('mail'))->first();
        $commandes = $dbCommandes->where('client',$user->id)->findAll();

        $produits = array();

        foreach ($commandes as $commande) {
            $produit = $dbProduits->where('id', $commande->produit)->first();

            if ($produit) {
                $vendeur = $dbUser->where('id', $produit->vendeur)->first();

                $produits[] = array('produit' => $produit, 'vendeur' => $vendeur, 'commande' => $commande);
            }
        }

        $data['error'] = $error;
        $data['produits'] = $produits;
        $data['user'] = $user;

        return view('dashboard_view', $data);
    }


    function afficheModifInfos($error = null) {
        //finir ça
        $data['error'] = $error;
        return view('modif_infos_view', $data);
    }

    function modifInfos() {
        $mail = session()->get('mail');
        $nv_mail = $_POST['mail'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $ancien_mdp = $_POST['ancien_mdp'];
        $nv_mdp = $_POST['nv_mdp'];
        $confirm_mdp = $_POST['confirm_mdp'];

        if ($nv_mail == "" || $nom == "" || $prenom == "") {
            return redirect()->to(base_url('public/Dashboard/afficheModfiInfos/incomplet'));
        }

        $dbUser = new DbUserModel();
        $user = $dbUser->where('mail', $mail)->first();

        $user->nom = $nom;
        $user->mail = $nv_mail;
        $user->prenom = $prenom;

        if ($nv_mdp != null) {

            if ($ancien_mdp != $user->mdp) {
                return redirect()->to(base_url('public/Dashboard/afficheModfiInfos/mdp'));
            } else if ($nv_mdp != $confirm_mdp) {
                return redirect()->to(base_url('public/Dashboard/afficheModfiInfos/confirm'));
            } else {
                $user->mdp = $nv_mdp;
            }
        }

        try {
            $dbUser->update($user->id, $user);
        } catch (DataException $e) {}


        session()->set('nom', $user->nom);
        session()->set('prenom', $user->prenom);
        session()->set('mail', $user->mail);
        session()->set('role', $user->role);

        return redirect()->to(base_url('public/Dashboard/afficheModfiInfos/ok'));
    }

    function ajoutProduit() {
        $id = session()->get('id');
        var_dump($id);
        $nom = $_POST['nom_produit'] ?? "";
        $prix = $_POST['prix'] ?? "";
        $stock = $_POST['stock'] ?? "";
        $categorie = $_POST['categorie'] ?? "";

        $desc = $_POST['desc'] ?? "";

        $session = \Config\Services::session();

        $dbProductModel = new DbProductModel();

        if ($nom === "" || $prix === "" || $stock === "" || $desc === "" || $categorie === "") {

            $session->set('nom_produit', $nom);
            $session->set('prix', $prix);
            $session->set('stock', $stock);
            $session->set('categorie', $categorie);
            $session->set('desc', $desc);

            return redirect()->to(base_url('public/Dashboard/index/ajout_incomplet'));
        }

        $session->remove(['nom_produit', 'prix', 'stock','categorie', 'desc']);


        $image = $this->request->getFile('image');

        if (!$image || !$image->isValid()) {
            return redirect()->back()->with('error', 'Image invalide');
        }

        $typesAutorises = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($image->getMimeType(), $typesAutorises)) {
            return redirect()->back()->with('error', 'Format image non autorisé');
        }

        $nvProduit = new \App\Entities\ProductEntity();

        $nvProduit->nom = $nom;
        $nvProduit->prix = $prix;
        $nvProduit->stock = $stock;
        $nvProduit->categorie = $categorie;
        $nvProduit->desc = $desc;
        $nvProduit->vendeur = $id;

        $dbProductModel->ajouterCaracteristiques($nvProduit);

        $productId = $dbProductModel->insert($nvProduit);


        $path = FCPATH . 'assets/imageProduit/';
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        $imagePath = $image->getTempName();
        $mime = $image->getMimeType();

        switch ($mime) {
            case 'image/jpeg':
                $src = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $src = imagecreatefrompng($imagePath);
                break;
            case 'image/webp':
                $src = imagecreatefromwebp($imagePath);
                break;
            case 'image/gif':
                $src = imagecreatefromgif($imagePath);
                break;
            case 'image/bmp':
                $src = imagecreatefrombmp($imagePath);
                break;
            default:
                return redirect()->back()->with('error', 'Image non supportée');
        }

        // Enregistrement en JPG
        imagejpeg($src, $path . $productId . '.jpg', 85);
        imagedestroy($src);

        return redirect()->to(base_url('public/Dashboard/index/ajout_ok'));
    }

    function devenirVendeur() {
        
        $mail = session()->get('mail');
        
        $dbUser = new DbUserModel();
        $user = $dbUser->where('mail', $mail)->first();
        $user->role = 'vendeur';

        try {
            $dbUser->update($user->id, $user);
        } catch (DataException $e) {}

        session()->set('role', $user->role);

        return $this->index();
    }

    function delete($id) {
        $dbProductModel = new DbProductModel();
        $dbProductModel->delete($id);

        $imagePath = FCPATH . 'assets/imageProduit/' . $id . '.jpg';
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        return redirect()->to(base_url('public/Dashboard'));
    }
}