<?php

namespace App\Models;

use CodeIgniter\Model;

class HistoriquePoidModel extends Model
{
    protected $table = 'historique_poids';
    protected $primaryKey = 'id_historique';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id_utilisateur',
        'poids',
        'imc',
    ];
    protected $useTimestamps = false;
    protected $createdField = 'date_mesure';
    protected $updatedField = null;

    public function findByUser(int $userId)
    {
        return $this->where('id_utilisateur', $userId)
                    ->orderBy('date_mesure', 'DESC')
                    ->findAll();
    }

    public function getLastMeasure(int $userId)
    {
        return $this->where('id_utilisateur', $userId)
                    ->orderBy('date_mesure', 'DESC')
                    ->first();
    }

    public function logWeightChange(int $userId, float $poids, float $imc)
    {
        return $this->insert([
            'id_utilisateur' => $userId,
            'poids' => $poids,
            'imc' => $imc,
        ]);
    }
}
