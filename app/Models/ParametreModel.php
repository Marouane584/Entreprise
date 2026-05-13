<?php

namespace App\Models;

use CodeIgniter\Model;

class ParametreModel extends Model
{
    protected $table = 'parametre';
    protected $primaryKey = 'id_parametre';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nom',
        'valeur',
        'description',
    ];
    protected $useTimestamps = false;

    public function findByNom(string $nom)
    {
        return $this->where('nom', $nom)->first();
    }

    public function getValeur(string $nom)
    {
        $param = $this->findByNom($nom);
        return $param ? $param['valeur'] : null;
    }

    public function setValeur(string $nom, string $valeur)
    {
        $param = $this->findByNom($nom);
        
        if ($param) {
            return $this->update($param['id_parametre'], ['valeur' => $valeur]);
        }
        
        return $this->insert([
            'nom' => $nom,
            'valeur' => $valeur,
        ]);
    }

    public function getAll()
    {
        $result = [];
        foreach ($this->findAll() as $param) {
            $result[$param['nom']] = $param['valeur'];
        }
        return $result;
    }
}
