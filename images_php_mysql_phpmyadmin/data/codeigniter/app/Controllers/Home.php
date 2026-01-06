<?php

namespace App\Controllers;

use App\Models\DbProductModel;

class Home extends BaseController
{
    public function index($products = null)
    {   
        $productModel = new DbProductModel();

        $session = \Config\Services::session();

        if ($products == null) {
            $data['products'] = $productModel->findAll();
        } else {
            $data['products'] = $products;
        }

        $data['categories'] = $this->getCategories();
        $data['session'] = $session;

        return view('home_view', $data);
    }

    public function recherche() {

        $productModel = new DbProductModel();
        $products = $productModel->findAll();

        $keyword = $_POST['keyword'] ?? "";

        if ($keyword != NULL and $keyword != "") {

            $products = $productModel->searchbar($keyword);
        }

        $selectedCategorie = $_POST['categorie'] ?? "";

        if ($selectedCategorie != NULL and $selectedCategorie != "tout" and $selectedCategorie != "") {

            $temp_products = array();

            foreach ($products as $product) {
                if ($product->categorie == $selectedCategorie) {
                    $temp_products[] = $product;
                }
            }

            $products = $temp_products;
        }

        return $this->index($products);
    }

    function getCategories() {
        $productModel = new DbProductModel();

        $data['products'] = $productModel->findAll();
        $categories = [];

        foreach ($data['products'] as $prod) {
            if (!in_array($prod->categorie, $categories)) {
                $categories[] = $prod->categorie;
            }
        }

        return $categories;
    }
}
