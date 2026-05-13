<?php

namespace App\Models;

use CodeIgniter\Model;

class PaiementGoldModel extends Model
{
    protected $table = 'paiement_gold';
    protected $primaryKey = 'id_paiement_gold';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_utilisateur',
        'montant',
        'statut',
        'date_paiement',
    ];

    // The database default sets date_paiement automatically.
    protected $useTimestamps = false;
    protected $createdField = 'date_paiement';
    protected $updatedField = null;

    public function findByUser(int $userId)
    {
        return $this->where('id_utilisateur', $userId)->findAll();
    }

    public function findSuccessfulPayment(int $userId)
    {
        return $this->where('id_utilisateur', $userId)
                    ->where('statut', 'completed')
                    ->orderBy('date_paiement', 'DESC')
                    ->first();
    }

    public function calculateTotalRevenue()
    {
        $result = $this->where('statut', 'completed')
                       ->selectSum('montant')
                       ->first();
        return (float) ($result['montant'] ?? 0);
    }

    public function countGoldSubscriptions()
    {
        return $this->where('statut', 'completed')->countAllResults();
    }

}
