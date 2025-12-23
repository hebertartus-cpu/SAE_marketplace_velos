<?php

namespace App\Controllers;

use App\Models\DbUserModel;

class Inscription extends BaseController
{
    public function index() {
        return view('inscription_view');
    }

    public function inscription() {
        // Récupérer l'instance de la classe Request
        $request = \Config\Services::request();

        $nom = $this->request->getPost('nom');
        $prenom = $this->request->getPost('prenom');
        $mail = $this->request->getPost('mail'); // faudra vérifier que c'est bien un mail
        $mdp = $this->request->getPost('mdp');
        $confirmMdp = $this->request->getPost('confirmMdp');

        $dbUserModel = new DbUserModel();

        // vérifie que le mot de passe est bien le même et que l'email n'existe pas déjà
        if ($mdp == $confirmMdp && empty($dbUserModel->where('mail', $mail)->findAll())) {

            $nvUser = new \App\Entities\UserEntity();

            $nvUser->nom = $nom;
            $nvUser->prenom = $prenom;
            $nvUser->mail = $mail;
            $nvUser->mdp = $mdp;

            $dbUserModel->insert($nvUser);

            $session = \Config\Services::session();

            $session->set('nom', $nom);
            $session->set('prenom', $prenom);
            $session->set('mail', $mail);

            return redirect()->to(base_url('public'));
        }

        return null;
    }

}