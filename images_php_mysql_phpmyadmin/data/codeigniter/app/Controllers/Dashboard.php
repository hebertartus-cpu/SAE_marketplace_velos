<?php

namespace App\Controllers;

use App\Models\DbCommandeModel;
use App\Models\DbProductModel;
use App\Models\DbUserModel;

class Dashboard extends BaseController
{
    function index() {
        if (session()->get('role') == 'client') {
            return $this->client();
        } else {
            return $this->vendeur();
        }
    }

    function client() {

        $dbCommandes = new DbCommandeModel();
        $dbUser = new DbUserModel();
        $dbProduits = new DbProductModel();

        $user = $dbUser->where('mail', session()->get('mail'))->first();
        $commandes = $dbCommandes->where('client',$user->id)->findAll();

        $produits = array();

        foreach ($commandes as $commande) {
            $produit = $dbProduits->where('id', $commande->produit)->first();

            $vendeur = $dbUser->where('id', $produit->vendeur)->first();

            $produits[] = array('produit' => $produit, 'vendeur' => $vendeur);
        }

        $data['produits'] = $produits;
        $data['user'] = $user;

        return view('dashboard_client_view', $data);
    }

    function vendeur() {
        return null;
    }
}