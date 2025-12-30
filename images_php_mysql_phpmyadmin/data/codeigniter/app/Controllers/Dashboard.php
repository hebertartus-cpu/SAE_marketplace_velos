<?php

namespace App\Controllers;

use App\Models\DbCommandeModel;
use App\Models\DbProductModel;
use App\Models\DbUserModel;
use CodeIgniter\Database\Exceptions\DataException;

class Dashboard extends BaseController
{
    function index($error = null) {
        $dbCommandes = new DbCommandeModel();
        $dbUser = new DbUserModel();
        $dbProduits = new DbProductModel();

        $user = $dbUser->where('mail', session()->get('mail'))->first();
        $commandes = $dbCommandes->where('client',$user->id)->findAll();

        $produits = array();

        foreach ($commandes as $commande) {
            $produit = $dbProduits->where('id', $commande->produit)->first();

            $vendeur = $dbUser->where('id', $produit->vendeur)->first();

            $produits[] = array('produit' => $produit, 'vendeur' => $vendeur, 'commande' => $commande);
        }

        $data['error'] = $error;
        $data['produits'] = $produits;
        $data['user'] = $user;

        return view('dashboard_view', $data);
    }

    function modifInfos() {
        $mail = session()->get('mail');
        $nv_mail = $_POST['mail'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $ancien_mdp = $_POST['ancien_mdp'];
        $nv_mdp = $_POST['nv_mdp'];
        $confirm_mdp = $_POST['confirm_mdp'];

        $dbUser = new DbUserModel();
        $user = $dbUser->where('mail', $mail)->first();

        $user->nom = $nom;
        $user->mail = $nv_mail;
        $user->prenom = $prenom;

        if ($nv_mdp != null) {

            if ($ancien_mdp != $user->mdp) {
                return $this->index("mdp");
            } else if ($nv_mdp != $confirm_mdp) {
                return $this->index("confirm");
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

        return $this->index("ok");
    }

    function ajoutProduit() {
        $id = session()->get('id');

        $nom = $_POST['nom_produit'] ?? "";
        $prix = $_POST['prix'] ?? "";
        $stock = $_POST['stock'] ?? "";
        $desc = $_POST['desc'] ?? "";

        $session = \Config\Services::session();

        $session->set('nom_produit', $nom);
        $session->set('prix', $prix);
        $session->set('stock', $stock);
        $session->set('desc', $desc);

        $dbProductModel = new DbProductModel();

        if ($nom === "" || $prix === "" || $stock === "" || $desc === "") {
            $error = "ajout_incomplet";
            return $this->index($error);
        }

        $nvProduit = new \App\Entities\ProductEntity();

        $nvProduit->nom = $nom;
        $nvProduit->prix = $prix;
        $nvProduit->stock = $stock;
        $nvProduit->desc = $desc;
        $nvProduit->vendeur = $id;

        $dbProductModel->insert($nvProduit);

        return redirect()->to(base_url('public/Dashboard'));
    }
}