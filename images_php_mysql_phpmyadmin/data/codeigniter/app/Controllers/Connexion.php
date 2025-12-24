<?php

namespace App\Controllers;

use App\Models\DbProductModel;

class Connexion extends BaseController
{
    public function index()
    {   
        return view('connexion_view');
    }
}