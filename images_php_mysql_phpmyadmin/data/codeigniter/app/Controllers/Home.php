<?php

namespace App\Controllers;

use App\Models\DbProductModel;

class Home extends BaseController
{
    public function index()
    {   
        $productModel = new DbProductModel();

        $session = \Config\Services::session();

        $data['products'] = $productModel->findAll();
        $data['categories'] = $this->getCategories();
        $data['session'] = $session;

        return view('home_view', $data);
    }

    public function recherche() {

        $selectedCategorie = $_POST['categorie'];

        if ($selectedCategorie == "tout") {
            return redirect()->to(base_url('public'));
        }

        $productModel = new DbProductModel();

        $session = \Config\Services::session();

        $data['products'] = $productModel->where('categorie', $selectedCategorie)->findAll();
        $data['categories'] = $this->getCategories();
        $data['session'] = $session;

        return view('home_view', $data);
    }

    public function searchbar() {
        $keyword = $_POST['keyword'];

        if ($keyword == "") {
            return redirect()->to(base_url('public'));
        }

        $productModel = new DbProductModel();

        $session = \Config\Services::session();

        $data['products'] = $productModel->searchbar($keyword);
        $data['categories'] = $this->getCategories();
        $data['session'] = $session;

        return view('home_view', $data);
    }

    function getCategories() {
        $productModel = new DbProductModel();

        $data['products'] = $productModel->findAll();
        $categories = [];

        foreach ($data['products'] as $prod) {
            $categories[] = $prod->categorie;
        }

        return $categories;
    }
}
