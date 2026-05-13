<?php

namespace App\Controllers;

use App\Models\PaiementGoldModel;

class PaiementsGoldController extends BaseController
{
    protected $paiementGoldModel;

    public function __construct()
    {
        $this->paiementGoldModel = new PaiementGoldModel();
    }

    public function index()
    {
        $paiements = $this->paiementGoldModel
            ->select('paiement_gold.*, utilisateur.nom AS user_nom, utilisateur.prenom AS user_prenom, utilisateur.email AS user_email')
            ->join('utilisateur', 'utilisateur.id_utilisateur = paiement_gold.id_utilisateur', 'left')
            ->orderBy('date_paiement', 'DESC')
            ->findAll();

        return view('admin/paiements/index', [
            'paiements' => $paiements,
        ]);
    }
}
