<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;
use App\Models\RegimeModel;
use App\Models\ActiviteSportiveModel;
use App\Models\CodeRechargeModel;
use App\Models\AchatRegimeModel;
use App\Models\PaiementGoldModel;

class AdminController extends BaseController
{
    private const OBJECTIF_LABELS = [
        'augmenter_mon_poids' => 'Augmenter mon poids',
        'reduire_mon_poids' => 'Reduire mon poids',
        'atteindre_mon_imc_ideal' => 'Atteindre mon IMC ideal',
    ];

    public function dashboard()
    {
        $utilisateurModel = new UtilisateurModel();
        $regimeModel = new RegimeModel();
        $activiteModel = new ActiviteSportiveModel();
        $codeModel = new CodeRechargeModel();
        $achatModel = new AchatRegimeModel();
        $goldModel = new PaiementGoldModel();

        // Statistiques principales
        $totalUsers = $utilisateurModel->countUsers();
        $goldUsers = $utilisateurModel->countGoldUsers();
        $totalRegimes = $regimeModel->countRegimes();
        $totalActivites = $activiteModel->countActivites();
        $totalCodes = $codeModel->countAllCodes();
        $totalSales = $achatModel->countSales();
        $totalRevenue = $achatModel->calculateRevenue();
        $totalGoldRevenue = $goldModel->calculateTotalRevenue();

        // Revenus par régime
        $revenueByRegime = [];
        $regimes = $regimeModel->findAll();
        foreach ($regimes as $regime) {
            $revenueByRegime[] = [
                'nom' => $regime['nom'],
                'revenue' => $achatModel->calculateRevenueByRegime($regime['id_regime']),
            ];
        }
        usort($revenueByRegime, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        // Utilisateurs par objectif
        $objectifs = array_keys(self::OBJECTIF_LABELS);
        $usersByObjectif = [];
        foreach ($objectifs as $obj) {
            $count = $utilisateurModel->where('objectif', $obj)->countAllResults();
            $usersByObjectif[] = [
                'objectif' => self::OBJECTIF_LABELS[$obj],
                'count' => $count,
            ];
        }

        // Codes par statut (utilise/utilisé normalisés)
        $rawCodeStatus = $codeModel
            ->select('statut, COUNT(*) AS total')
            ->groupBy('statut')
            ->findAll();

        $codeStatus = [
            'disponible' => 0,
            'utilise' => 0,
            'invalide' => 0,
        ];
        foreach ($rawCodeStatus as $row) {
            $status = strtolower((string) ($row['statut'] ?? ''));
            if ($status === 'utilisé') {
                $status = 'utilise';
            }
            if (isset($codeStatus[$status])) {
                $codeStatus[$status] += (int) $row['total'];
            }
        }

        // Revenus mensuels (6 derniers mois)
        $db = \Config\Database::connect();
        $revenueRows = $db->table('achat_regime a')
            ->select('DATE_FORMAT(a.date_achat, "%Y-%m") AS ym, SUM(a.prix_final) AS total_revenue', false)
            ->where('a.date_achat >=', date('Y-m-01', strtotime('-5 months')))
            ->groupBy('ym')
            ->orderBy('ym', 'ASC')
            ->get()
            ->getResultArray();

        $revenueByMonthMap = [];
        foreach ($revenueRows as $row) {
            $revenueByMonthMap[(string) $row['ym']] = (float) ($row['total_revenue'] ?? 0);
        }

        $monthlyLabels = [];
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $monthlyLabels[] = $ym;
            $monthlyRevenue[] = round($revenueByMonthMap[$ym] ?? 0, 2);
        }

        // Tableau croise: objectif utilisateur x objectif regime achete
        $crossRows = $db->table('achat_regime a')
            ->select('u.objectif AS user_objectif, r.objectif AS regime_objectif, COUNT(*) AS total')
            ->join('utilisateur u', 'u.id_utilisateur = a.id_utilisateur')
            ->join('regime r', 'r.id_regime = a.id_regime')
            ->groupBy(['u.objectif', 'r.objectif'])
            ->get()
            ->getResultArray();

        $crossTable = [];
        foreach ($objectifs as $userObj) {
            $crossTable[$userObj] = [];
            foreach ($objectifs as $regimeObj) {
                $crossTable[$userObj][$regimeObj] = 0;
            }
        }

        foreach ($crossRows as $row) {
            $userObj = (string) ($row['user_objectif'] ?? '');
            $regimeObj = (string) ($row['regime_objectif'] ?? '');
            if (isset($crossTable[$userObj][$regimeObj])) {
                $crossTable[$userObj][$regimeObj] = (int) ($row['total'] ?? 0);
            }
        }

        return view('admin/dashboard', [
            'stats' => [
                'users' => $totalUsers,
                'gold_users' => $goldUsers,
                'codes' => $totalCodes,
                'regimes' => $totalRegimes,
                'activites' => $totalActivites,
                'sales' => $totalSales,
                'revenue' => $totalRevenue,
                'gold_revenue' => $totalGoldRevenue,
            ],
            'revenueByRegime' => $revenueByRegime,
            'usersByObjectif' => $usersByObjectif,
            'monthlyLabels' => $monthlyLabels,
            'monthlyRevenue' => $monthlyRevenue,
            'codeStatus' => $codeStatus,
            'crossTable' => $crossTable,
            'objectifLabels' => self::OBJECTIF_LABELS,
        ]);
    }

    public function regimes()
    {
        return redirect()->to('/admin/regimes');
    }

    public function activites()
    {
        return redirect()->to('/admin/activites');
    }

    public function codes()
    {
        return redirect()->to('/admin/codes');
    }

    public function parametres()
    {
        return redirect()->to('/admin/parametres');
    }
}