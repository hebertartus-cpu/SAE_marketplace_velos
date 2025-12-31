<?php

namespace App\Controllers;

use App\Models\DbProductModel;

class ModifProduit extends BaseController
{
    function index($id)
    {   
        $productModel = new DbProductModel();
        $data['data'] = $productModel->findAll();
        $data['product'] = $productModel->find($id);

        return view('modif_produit_view', $data);
    }

    function modifProduit()
    {
        $productModel = new DbProductModel();

        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $prix = $_POST['prix'];
        $stock = $_POST['stock'];
        $desc = $_POST['desc'];

        $product = $productModel->find($id);

        $product->nom = $nom;
        $product->prix = $prix;
        $product->stock = $stock;
        $product->desc = $desc;

        $productModel->update($id, $product);

        return redirect()->to(base_url('public/Dashboard'));
    }
}

?>