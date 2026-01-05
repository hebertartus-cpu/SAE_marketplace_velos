<?php

namespace App\Models;

use CodeIgniter\Model;

class DbProductModel extends Model
{
    protected $table = 'product'; // Nom de la table
    protected $primaryKey = 'id'; // Clé primaire
    protected $returnType = \App\Entities\ProductEntity::class;  // Retourne une instance de ProductEntity
    protected $allowedFields = ['nom', 'prix', 'stock', 'desc','categorie', 'vendeur'];

    public function searchbar($keyword) {
        return $this->table('product')
                    ->like('nom', $keyword)
                    ->orLike('desc', $keyword)
                    ->findAll();
    }
}