<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;

class AdminAuth extends BaseController
{
    public function loginForm()
    {
        return view('admin/login');
    }

    public function login()
    {
        $utilisateurModel = new UtilisateurModel();
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->with('error', 'Veuillez renseigner votre email et votre mot de passe.');
        }

        $user = $utilisateurModel->where('email', $email)->first();

        if (! $user) {
            return redirect()->back()->with('error', 'Email ou mot de passe incorrect.');
        }

        $stored = (string) ($user['mot_de_passe'] ?? '');
        $verified = false;

        // Try bcrypt verification first, then fall back to plaintext for demo data
        if ($stored !== '' && password_verify($password, $stored)) {
            $verified = true;
        } elseif ($stored === $password) {
            $verified = true;
        }

        if (! $verified) {
            return redirect()->back()->with('error', 'Email ou mot de passe incorrect.');
        }

        if (($user['role'] ?? '') !== 'admin') {
            return redirect()->back()->with('error', 'Accès réservé aux administrateurs.');
        }

        $session = session();
        $session->set([
            'user_id' => $user['id_utilisateur'],
            'user_name' => trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')),
            'user_email' => $user['email'] ?? null,
            'user_role' => $user['role'] ?? 'utilisateur',
            'profile_completed' => !empty($user['objectif']),
            'profile' => [],
            'solde' => isset($user['solde']) ? (float) $user['solde'] : 0.0,
            'is_gold' => !empty($user['is_gold']),
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Connexion administrateur réussie.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('success', 'Vous êtes déconnecté.');
    }
}
