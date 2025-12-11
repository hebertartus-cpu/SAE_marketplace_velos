<?php

namespace App\Controllers;

use App\Models\DbProductModel;

class Home extends BaseController
{
    public function index()
    {   
        $productModel = new DbProductModel();
        $data['products'] = $productModel->findAll();
        return view('home_view', $data);
    }
}
