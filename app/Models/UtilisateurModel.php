<?php

namespace App\Models;

use CodeIgniter\Model;

class UtilisateurModel extends Model
{
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'genre',
        'taille',
        'poids',
        'imc',
        'objectif',
        'solde',
        'is_gold',
        'role',
    ];

    protected $useTimestamps = false;
    protected $createdField = 'date_creation';
    protected $updatedField = null;

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function findAdmin()
    {
        return $this->where('role', 'admin')->first();
    }

    public function countUsers()
    {
        return $this->countAllResults();
    }

    public function countGoldUsers()
    {
        return $this->where('is_gold', 1)->countAllResults();
    }

}
