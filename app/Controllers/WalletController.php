<?php

namespace App\Controllers;

use App\Models\CodeRechargeModel;
use App\Models\UtilisateurModel;

class WalletController extends BaseController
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

        return view('wallet/index', ['balance' => (float) $user['solde']]);
    }

    public function recharge()
    {
        $code = trim((string) $this->request->getPost('code'));

        if ($code === '') {
            return redirect()->back()->with('error', 'Veuillez saisir un code de recharge.');
        }

        $user = $this->getCurrentUser();

        if (! is_array($user)) {
            return redirect()->to('/login');
        }

        $codeModel = new CodeRechargeModel();
        $validation = $codeModel->validateCode($code);

        if (($validation['valid'] ?? false) !== true) {
            return redirect()->back()->with('error', (string) ($validation['message'] ?? 'Code invalide ou expiré.'));
        }

        $newBalance = (float) $user['solde'] + (float) $validation['amount'];

        (new UtilisateurModel())->update($user['id_utilisateur'], ['solde' => $newBalance]);
        $codeModel->useCode($code, (int) $user['id_utilisateur']);

        session()->set('solde', $newBalance);

        return redirect()->to('/wallet')->with('success', 'Wallet rechargé avec succès.');
    }
}
