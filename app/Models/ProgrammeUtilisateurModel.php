<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgrammeUtilisateurModel extends Model
{
    protected $table = 'programme_utilisateur';
    protected $primaryKey = 'id_programme';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id_utilisateur',
        'id_regime',
        'id_activite',
        'objectif',
        'imc_depart',
        'poids_depart',
        'poids_vise',
        'duree_jours',
    ];
    protected $useTimestamps = false;
    protected $createdField = 'date_creation';
    protected $updatedField = null;

    public function findByUser(int $userId)
    {
        return $this->where('id_utilisateur', $userId)->findAll();
    }

    public function findCurrentProgram(int $userId)
    {
        return $this->where('id_utilisateur', $userId)
                    ->orderBy('date_creation', 'DESC')
                    ->first();
    }

    public function getProgramDetails(int $programId)
    {
        $program = $this->find($programId);
        
        if (!$program) {
            return null;
        }

        $regimeModel = new RegimeModel();
        $activiteModel = new ActiviteSportiveModel();

        return [
            'programme' => $program,
            'regime' => $regimeModel->find($program['id_regime']),
            'activite' => $activiteModel->find($program['id_activite']),
        ];
    }
}
