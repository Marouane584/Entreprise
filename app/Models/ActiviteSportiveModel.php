<?php

namespace App\Models;

use CodeIgniter\Model;


class ActiviteSportiveModel extends Model
{
    protected $table = 'activite_sportive';
    protected $primaryKey = 'id_activite';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nom',
        'description',
        'duree_minutes',
        'calories',
        'niveau',
        'objectif',
    ];


    protected $useTimestamps = false;
    protected $createdField = 'date_creation';
    protected $updatedField = null;

    public function findByObjectif(string $objectif)
    {
        return $this->where('objectif', $objectif)->findAll();
    }

    public function findByNiveau(string $niveau)
    {
        return $this->where('niveau', $niveau)->findAll();
    }

    public function countActivites()
    {
        return $this->countAllResults();
    }

}
