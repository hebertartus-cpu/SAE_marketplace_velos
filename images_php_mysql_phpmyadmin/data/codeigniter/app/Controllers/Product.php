<?php 
namespace App\Controllers;

use App\Models\DbProductModel;

class Product extends BaseController {
    public function index($id) {

        $productModel = new DbProductModel();
        $data['data'] = $productModel->findAll();
        $data['product'] = $productModel->find($id);

        return view("product_view.php", $data);
    }
}