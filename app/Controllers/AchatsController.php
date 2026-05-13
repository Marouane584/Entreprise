<?php

namespace App\Controllers;

use App\Models\AchatRegimeModel;

class AchatsController extends BaseController
{
    protected $achatModel;

    public function __construct()
    {
        $this->achatModel = new AchatRegimeModel();
    }

    public function index()
    {
        $achats = $this->achatModel
            ->select('achat_regime.*, utilisateur.nom AS user_nom, utilisateur.prenom AS user_prenom, utilisateur.email AS user_email, regime.nom AS regime_nom')
            ->join('utilisateur', 'utilisateur.id_utilisateur = achat_regime.id_utilisateur', 'left')
            ->join('regime', 'regime.id_regime = achat_regime.id_regime', 'left')
            ->orderBy('date_achat', 'DESC')
            ->findAll();

        return view('admin/achats/index', [
            'achats' => $achats,
        ]);
    }
}
