<?php

namespace App\Controllers;

use App\Models\PaiementGoldModel;
use App\Models\UtilisateurModel;

class GoldController extends BaseController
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

        return view('gold', ['isGold' => (bool) $user['is_gold']]);
    }

    public function subscribe()
    {
        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        if ((bool) $user['is_gold']) {
            return redirect()->to('/gold')->with('success', 'Option Gold déjà activée.');
        }

        $goldPrice = 50000.00;

        if ((float) $user['solde'] < $goldPrice) {
            return redirect()->back()->with('error', 'Solde insuffisant pour activer Gold. Rechargez votre wallet.');
        }

        (new UtilisateurModel())->update($user['id_utilisateur'], [
            'solde' => (float) $user['solde'] - $goldPrice,
            'is_gold' => 1,
        ]);

        (new PaiementGoldModel())->insert([
            'id_utilisateur' => $user['id_utilisateur'],
            'montant' => $goldPrice,
            'statut' => 'completed',
        ]);

        session()->set('is_gold', true);
        session()->set('solde', (float) $user['solde'] - $goldPrice);

        return redirect()->to('/gold')->with('success', 'Option Gold activée. Vous bénéficiez maintenant de 15% de remise.');
    }
}
