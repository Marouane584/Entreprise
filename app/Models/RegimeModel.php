<?php

namespace App\Models;

use CodeIgniter\Model;

class RegimeModel extends Model
{
    protected $table = 'regime';
    protected $primaryKey = 'id_regime';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'nom',
        'description',
        'objectif',
        'duree_jours',
        'prix',
        'variation_poids',
        'pourcentage_viande',
        'pourcentage_poisson',
        'pourcentage_volaille',
    ];

    protected $useTimestamps = false;
    protected $createdField = 'date_creation';
    protected $updatedField = null;

    public function findByObjectif(string $objectif)
    {
        return $this->where('objectif', $objectif)->findAll();
    }

    public function getPriceByDuration(int $id, int $duree): ?float
    {
        $regime = $this->find($id);
        if (!$regime) {
            return null;
        }
        
        $basePrice = (float) $regime['prix'];
        $baseDuration = (int) $regime['duree_jours'];
        
        if ($duree === $baseDuration) {
            return $basePrice;
        }
        
        // Ajuster le prix proportionnellement à la durée
        return round(($basePrice / $baseDuration) * $duree, 2);
    }

    public function countRegimes()
    {
        return $this->countAllResults();
    }

}
