<?php 
namespace App\Controllers;

use App\Entities\CommandeEntity;
use App\Models\DbCommandeModel;
use App\Models\DbProductModel;

class Product extends BaseController {
    public function index($id) {

        $productModel = new DbProductModel();
        $data['data'] = $productModel->findAll();
        $data['product'] = $productModel->find($id);
        session()->set("currentProductId", $id);

        return view("product_view.php", $data);
    }

    public function acheter() {

        $id = session()->get("currentProductId");

        $productModel = new DbProductModel();
        $data['data'] = $productModel->findAll();
        $product = $productModel->find($id);
        $data['product'] = $product;

        $commande = new CommandeEntity();

        $commande->produit = $id;
        $commande->client = session()->get("id");
        $commande->quantite = $this->request->getPost("quantite");

        session()->set('current_commande', $commande);

        $data['quantite'] = $commande->quantite;

        if (session()->get("id") == null) {
            return redirect()->to(base_url('public/Connexion'));
        }

        return view("confirme_achat_view.php", $data);
    }

    public function achatConfirme(){

        $commande = session()->get("current_commande");

        $productModel = new DbProductModel();
        $product = $productModel->find($commande->produit);

        $product->stock -= $commande->quantite;
        $productModel->save($product);

        $commandeModel = new DbCommandeModel();
        $commandeModel->save($commande);

        return redirect()->to(base_url('public'));
    }
}