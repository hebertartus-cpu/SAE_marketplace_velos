<?php

namespace App\Models;

use CodeIgniter\Model;

class DbProductModel extends Model
{
    protected $table = 'product'; // Nom de la table
    protected $primaryKey = 'id'; // Clé primaire
    protected $returnType = \App\Entities\ProductEntity::class;  // Retourne une instance de ProductEntity
    protected $allowedFields = ['nom', 'prix', 'stock', 'desc','categorie', 'vendeur'];

    protected function mapEntity(array $data)
    {
        if (! isset($data['data'])) {
            return $data;
        }

        $payload = $data['data'];

        // Handle findAll/where results (array of rows)
        if (is_array($payload) && $payload !== [] && is_array(reset($payload))) {
            $mapped = [];
            foreach ($payload as $row) {
                if (is_array($row)) {
                    $mapped[] = \App\Factories\VeloFactory::fromArray($row);
                } else {
                    $mapped[] = $row;
                }
            }
            $data['data'] = $mapped;
            return $data;
        }

        // Handle single row
        if (is_array($payload)) {
            $data['data'] = \App\Factories\VeloFactory::fromArray($payload);
            return $data;
        }

        return $data;
    }

    public function searchbar($keyword) {
        return $this->table('product')
            ->like('nom', $keyword)
            ->orLike('desc', $keyword)
            ->findAll();
    }
}