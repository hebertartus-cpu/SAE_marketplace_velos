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
        $data['session'] = $session;
        return view('home_view', $data);
    }
}
