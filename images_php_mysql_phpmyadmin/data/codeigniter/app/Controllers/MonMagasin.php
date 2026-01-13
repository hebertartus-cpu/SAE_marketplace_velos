<?php

namespace App\Controllers;

use App\Models\DbCommandeModel;
use App\Models\DbProductModel;
use App\Models\DbUserModel;

class MonMagasin extends BaseController {
    function index() {

        if (session()->get('role') == null) {
            return redirect()->to(base_url('Connexion'));
        }
        if (session()->get('role') != "vendeur") {
            return redirect()->to(base_url('/'));
        }

        session()->remove(['nom_produit', 'prix', 'stock', 'categorie', 'desc']);

        $data['produits'] = $this->getProduits(session('id'));

        return view('gerer_prod_view', $data);
    }

    function getProduits($userId) {
        if (session()->get('role') == null) {
            return redirect()->to(base_url('Connexion'));
        }
        if (session()->get('role') != "vendeur") {
            return redirect()->to(base_url('/'));
        }
        $dbProduct = new DbProductModel();

        $products = $dbProduct->where('vendeur', $userId)->findAll();

        $data = [];

        $dbUser = new DbUserModel();

        foreach ($products as $product) {
            $user = $dbUser->where('id', $product->vendeur)->first();

            $data[] = ['produit' => $product, 'user' => $user];
        }

        return $data;
    }

    function deleteProduit($id) {
        if (session()->get('role') == null) {
            return redirect()->to(base_url('Connexion'));
        }
        if (session()->get('role') != "vendeur" || session()->get('role') != "moderateur") {
            return redirect()->to(base_url('/'));
        }
        $dbProductModel = new DbProductModel();
        $dbProductModel->delete($id);

        $dbCommande = new DbCommandeModel();

        $dbCommande->where('produit', $id)->delete();

        $imagePath = FCPATH . 'assets/imageProduit/' . $id . '.jpg';
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        return redirect()->to(base_url('MonMagasin'));
    }
}