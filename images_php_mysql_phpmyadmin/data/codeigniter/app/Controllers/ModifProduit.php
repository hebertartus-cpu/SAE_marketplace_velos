<?php

namespace App\Controllers;

use App\Models\DbProductModel;
use CodeIgniter\Database\Exceptions\DataException;

class ModifProduit extends BaseController
{
    function index($id)
    {   
        $productModel = new DbProductModel();
        $data['data'] = $productModel->findAll();
        $data['product'] = $productModel->find($id);

        session()->set('nom_produit', $data['product']->nom);
        session()->set('prix', $data['product']->prix);
        session()->set('stock', $data['product']->stock);
        session()->set('categorie', $data['product']->categorie);
        session()->set('desc', $data['product']->desc);

        return view('modif_produit_view', $data);
    }

    function modifProduit()
    {
        $productModel = new DbProductModel();

        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $prix = $_POST['prix'];
        $stock = $_POST['stock'];
        $categorie = $_POST['categorie'];
        $desc = $_POST['desc'];

        $product = $productModel->find($id);

        $product->nom = $nom;
        $product->prix = $prix;
        $product->stock = $stock;
        $product->categorie = $categorie;
        $product->desc = $desc;

        try {
            $productModel->update($id, $product);
        } catch (DataException $e) {}
        return redirect()->to(base_url('public/Dashboard'));
    }
}

?>