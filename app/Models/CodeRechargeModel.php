<?php

namespace App\Models;

use CodeIgniter\Model;

class CodeRechargeModel extends Model
{
    protected $table = 'code_recharge';
    protected $primaryKey = 'id_code';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'code',
        'montant',
        'statut',
        'id_utilisateur',
        'date_utilisation',
        'date_expiration',
    ];


    protected $useTimestamps = false;

    public function findByCode(string $code)
    {
        return $this->where('code', strtoupper($code))->first();
    }

    public function findAvailable()
    {
        return $this->where('statut', 'disponible')
                    ->where('(date_expiration IS NULL OR date_expiration >= CURDATE())')
                    ->findAll();
    }

    public function validateCode(string $code)
    {
        $codeRecord = $this->findByCode($code);
        
        if (!$codeRecord) {
            return ['valid' => false, 'message' => 'Code non trouvé'];
        }

        $status = strtolower((string) $codeRecord['statut']);
        if ($status !== 'disponible') {
            return ['valid' => false, 'message' => 'Code déjà utilisé'];
        }

        if ($codeRecord['date_expiration'] && $codeRecord['date_expiration'] < date('Y-m-d')) {
            return ['valid' => false, 'message' => 'Code expiré'];
        }

        return ['valid' => true, 'amount' => $codeRecord['montant']];
    }

    public function useCode(string $code, int $userId): bool
    {
        $record = $this->findByCode($code);
        if (! is_array($record)) {
            return false;
        }

        return $this->update($record['id_code'], [
            'statut' => 'utilise',
            'id_utilisateur' => $userId,
            'date_utilisation' => date('Y-m-d H:i:s'),
        ]);
    }

    public function countAvailableCodes()
    {
        return $this->where('statut', 'disponible')->countAllResults();
    }

    public function countAllCodes()
    {
        return $this->countAllResults();
    }

}
