<?php

namespace App\Models;

use CodeIgniter\Model;

class AchatRegimeModel extends Model
{
    protected $table            = 'achat_regime';
    protected $primaryKey       = 'id_achat';
    protected $returnType       = 'array';        // ✅ Suppression du doublon
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'id_utilisateur',
        'id_regime',
        'prix_initial',
        'reduction',
        'prix_final',
        'date_achat',
    ];

    // The database default sets date_achat automatically.
    protected $useTimestamps = false;
    protected $createdField  = 'date_achat';
    protected $updatedField  = null;

    public function findByUser(int $userId): array
    {
        return $this->where('id_utilisateur', $userId)->findAll();
    }

    public function findByRegime(int $regimeId): array
    {
        return $this->where('id_regime', $regimeId)->findAll();
    }

    public function calculateRevenue(): float
    {
        $result = $this->selectSum('prix_final')->first();
        return (float) ($result['prix_final'] ?? 0);
    }

    public function calculateRevenueByRegime(int $regimeId): float
    {
        $result = $this->where('id_regime', $regimeId)
                       ->selectSum('prix_final')
                       ->first();
        return (float) ($result['prix_final'] ?? 0);
    }

    public function countSales(): int
    {
        return (int) $this->countAllResults();
    }
}