<?php

namespace App\Controllers;

use App\Models\AchatRegimeModel;
use App\Models\ActiviteSportiveModel;
use App\Models\RegimeModel;
use App\Models\UtilisateurModel;
use App\Models\ProgrammeUtilisateurModel;

class DashboardController extends BaseController
{
    protected function getCurrentUser(): ?array
    {
        $userId = session('user_id');

        if (! $userId) {
            return null;
        }

        return (new UtilisateurModel())->find($userId);
    }

    public function index()
    {
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $profile = [
            'genre' => $user['genre'],
            'taille' => $this->normalizeTaille((float) $user['taille']),
            'poids' => (float) $user['poids'],
            'imc' => (float) $user['imc'],
            'objectif' => $user['objectif'],
        ];

        $recommendedRegime = $this->findRecommendedRegime($user['objectif']);
        $recommendedActivity = $this->findRecommendedActivity($user['objectif']);

        // Statistiques utilisateur pour le dashboard (derniers 6 mois)
        $achatModel = new AchatRegimeModel();
        $userPurchases = $achatModel->where('id_utilisateur', $user['id_utilisateur'])->orderBy('date_achat', 'ASC')->findAll();

        // Préparer les labels pour les 6 derniers mois
        $months = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = (new \DateTime())->modify("-{$i} months")->format('Y-m');
            $months[] = $m;
            $counts[$m] = 0;
        }

        foreach ($userPurchases as $p) {
            $ym = (new \DateTime($p['date_achat']))->format('Y-m');
            if (array_key_exists($ym, $counts)) {
                $counts[$ym]++;
            }
        }

        $purchasesByMonth = array_values($counts);

        // Top régimes achetés par l'utilisateur
        $regimeCounts = [];
        foreach ($userPurchases as $p) {
            $rid = (int) $p['id_regime'];
            if (! isset($regimeCounts[$rid])) {
                $regimeCounts[$rid] = 0;
            }
            $regimeCounts[$rid]++;
        }

        $regimeModel = new RegimeModel();
        $topRegimes = [];
        foreach ($regimeCounts as $rid => $cnt) {
            $r = $regimeModel->find($rid);
            $topRegimes[] = [
                'name' => $r['titre'] ?? ('Régime #' . $rid),
                'count' => $cnt,
            ];
        }

        $programPurchased = count($userPurchases) > 0;

        $message = 'Complétez votre profil pour recevoir une suggestion.';

        if ($profile['imc'] > 0) {
            if ($profile['imc'] < 18.5) {
                $message = 'Maigreur : augmentez votre apport calorique et privilégiez la musculation.';
            } elseif ($profile['imc'] > 25) {
                $message = 'Surpoids : privilégiez un déficit calorique et du cardio régulier.';
            } else {
                $message = 'IMC normal : gardez un équilibre alimentaire et une activité physique régulière.';
            }
        }

        $dashboardName = trim((string) ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));

        return view('dashboard', [
            'profile' => $profile,
            'taille' => $profile['taille'],
            'poids' => $profile['poids'],
            'imc' => $profile['imc'],
            'recommendation' => $message,
            'regime' => $recommendedRegime,
            'activity' => $recommendedActivity,
            'solde' => (float) $user['solde'],
            'isGold' => (bool) $user['is_gold'],
            'discountPercent' => $user['is_gold'] ? 15 : 0,
            'finalPrice' => is_array($recommendedRegime) ? round((float) $recommendedRegime['prix'] * ($user['is_gold'] ? 0.85 : 1), 2) : null,
            'programPurchased' => $programPurchased > 0,
            'dashboardName' => $dashboardName ?: 'Utilisateur',
        ]);
    }

    protected function findRecommendedRegime(string $objectif): ?array
    {
        $regimeModel = new RegimeModel();

        $regime = $regimeModel
            ->where('objectif', $objectif)
            ->orderBy('prix', 'ASC')
            ->first();

        if (is_array($regime)) {
            return $regime;
        }

        return $regimeModel->orderBy('prix', 'ASC')->first();
    }

    protected function findRecommendedActivity(string $objectif): ?array
    {
        $activityModel = new ActiviteSportiveModel();

        $activity = $activityModel
            ->where('objectif', $objectif)
            ->orderBy('niveau', 'ASC')
            ->first();

        if (is_array($activity)) {
            return $activity;
        }

        return $activityModel->orderBy('duree_minutes', 'ASC')->first();
    }

    public function purchaseRegime()
    {
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $regime = $this->findRecommendedRegime($user['objectif']);

        if (! is_array($regime)) {
            return redirect()->back()->with('error', 'Aucun régime disponible pour votre objectif.');
        }

        $discount = $user['is_gold'] ? 0.15 : 0;
        $price = (float) $regime['prix'];
        $finalPrice = round($price * (1 - $discount), 2);

        if ((float) $user['solde'] < $finalPrice) {
            return redirect()->back()->with('error', 'Solde insuffisant pour acheter ce régime. Rechargez votre wallet.');
        }

        $userModel = new UtilisateurModel();
        $userModel->update($user['id_utilisateur'], [
            'solde' => (float) $user['solde'] - $finalPrice,
        ]);

        (new AchatRegimeModel())->insert([
            'id_utilisateur' => $user['id_utilisateur'],
            'id_regime' => $regime['id_regime'],
            'prix_initial' => $price,
            'reduction' => $discount * 100,
            'prix_final' => $finalPrice,
        ]);

        session()->set('solde', (float) $user['solde'] - $finalPrice);

        return redirect()->back()->with('success', 'Régime acheté avec succès.');
    }

    public function bmi()
    {
        return redirect()->to('/dashboard');
    }

    public function objectives()
    {
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $regimeModel = new RegimeModel();
        $objectifOptions = array_unique(array_column($regimeModel->select('objectif')->distinct()->findAll(), 'objectif'));
        sort($objectifOptions, SORT_STRING);
        $objectifOptions = array_values(array_filter($objectifOptions, fn($option) => $option !== 'maintenir'));

        if (empty($objectifOptions)) {
            $objectifOptions = [
                'Perte de poids',
                'Gain musculaire',
                'Remise en forme',
            ];
        }

        $profile = [
            'genre' => $user['genre'],
            'taille' => $this->normalizeTaille((float) $user['taille']),
            'poids' => (float) $user['poids'],
            'imc' => (float) $user['imc'],
            'objectif' => $user['objectif'],
        ];

        $dashboardName = trim((string) ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));

        return view('dashboard_objectif', [
            'profile' => $profile,
            'dashboardName' => $dashboardName ?: 'Utilisateur',
            'objectifOptions' => $objectifOptions,
            'currentObjectif' => $user['objectif'],
        ]);
    }

    public function updateObjective()
    {
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $objective = trim((string) $this->request->getPost('objectif'));

        if ($objective === '') {
            return redirect()->back()->with('error', 'Veuillez sélectionner un objectif valide.');
        }

        if ($objective !== $user['objectif']) {
            $achatModel = new AchatRegimeModel();
            $hasPreviousPurchase = $achatModel->where('id_utilisateur', $user['id_utilisateur'])->countAllResults() > 0;

            if ($hasPreviousPurchase) {
                return redirect()->back()->with('error', 'Vous avez déjà payé un régime pour votre ancien objectif. Pour changer d’objectif, vous devez acheter un nouveau programme.');
            }
        }

        $userModel = new UtilisateurModel();
        $userModel->update($user['id_utilisateur'], ['objectif' => $objective]);

        session()->set('profile', [
            'genre' => $user['genre'],
            'taille' => $this->normalizeTaille((float) $user['taille']),
            'poids' => (float) $user['poids'],
            'imc' => (float) $user['imc'],
            'objectif' => $objective,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Votre objectif a été mis à jour avec succès.');
    }

    public function selectRegimen()
    {
        $regimeModel = new RegimeModel();
        $profile = session('profile') ?? [];
        $objectif = $profile['objectif'] ?? null;

        $regimes = [];
        if ($objectif) {
            $regimes = $regimeModel->findByObjectif($objectif);
        } else {
            $regimes = $regimeModel->findAll();
        }

        return view('dashboard/select_regime', [
            'regimes' => $regimes,
            'objectif' => $objectif,
        ]);
    }

    public function selectActivite()
    {
        $activiteModel = new ActiviteSportiveModel();
        $profile = session('profile') ?? [];
        $objectif = $profile['objectif'] ?? null;

        $activites = [];
        if ($objectif) {
            $activites = $activiteModel->findByObjectif($objectif);
        } else {
            $activites = $activiteModel->findAll();
        }

        return view('dashboard/select_activite', [
            'activites' => $activites,
            'objectif' => $objectif,
        ]);
    }

    public function saveProgram()
    {
        $id_regime = (int) $this->request->getPost('id_regime');
        $id_activite = (int) $this->request->getPost('id_activite');
        $objectif = $this->request->getPost('objectif');

        if ($id_regime <= 0 || $id_activite <= 0) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un régime et une activité.');
        }

        $regimeModel = new RegimeModel();
        $activiteModel = new ActiviteSportiveModel();
        $programModel = new ProgrammeUtilisateurModel();

        $regime = $regimeModel->find($id_regime);
        $activite = $activiteModel->find($id_activite);

        if (!$regime || !$activite) {
            return redirect()->back()->with('error', 'Régime ou activité invalide.');
        }

        $userId = (int) session('user_id');
        $profile = session('profile') ?? [];

        $programData = [
            'id_utilisateur' => $userId,
            'id_regime' => $id_regime,
            'id_activite' => $id_activite,
            'objectif' => $objectif ?? '',
            'imc_depart' => (float) ($profile['imc'] ?? 0),
            'poids_depart' => (float) ($profile['poids'] ?? 0),
            'poids_vise' => round((float) ($profile['poids'] ?? 0) + (float) ($regime['variation_poids'] ?? 0), 2),
            'duree_jours' => (int) $regime['duree_jours'],
        ];

        $programModel->insert($programData);

        session()->set('program', [
            'regime' => $regime,
            'activite' => $activite,
        ]);

        return redirect()->to('/dashboard/export-pdf')->with('success', 'Programme créé avec succès.');
    }

    public function exportPdf()
    {
        // Prefer program from session if present (created via saveProgram)
        $program = session('program') ?? [];
        $profile = session('profile') ?? [];

        if (! empty($program)) {
            return view('pdf_preview', [
                'profile' => $profile,
                'program' => $program,
            ]);
        }

        // Otherwise fallback to current user and recommended items
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $profile = [
            'nom' => $user['nom'] ?? null,
            'prenom' => $user['prenom'] ?? null,
            'email' => $user['email'] ?? null,
            'taille' => isset($user['taille']) ? $this->normalizeTaille((float) $user['taille']) : 0.0,
            'poids' => isset($user['poids']) ? (float) $user['poids'] : 0.0,
            'imc' => isset($user['imc']) ? (float) $user['imc'] : 0.0,
            'objectif' => $user['objectif'] ?? null,
            'solde' => isset($user['solde']) ? (float) $user['solde'] : 0.0,
            'is_gold' => !empty($user['is_gold']),
        ];

        $regime = $this->findRecommendedRegime($user['objectif']);
        $activity = $this->findRecommendedActivity($user['objectif']);

        return view('pdf_preview', [
            'profile' => $profile,
            'regime' => $regime,
            'activity' => $activity,
        ]);
    }
}
