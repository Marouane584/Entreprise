<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        return view('login');
    }

    public function login()
    {
        $session = session();
        $utilisateurModel = new UtilisateurModel();

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->with('error', 'Veuillez renseigner votre email et votre mot de passe.');
        }

        // Récupérer l'utilisateur et vérifier le mot de passe (hashé)
        $user = $utilisateurModel->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['mot_de_passe'])) {
            return redirect()->back()->with('error', 'Email ou mot de passe incorrect.');
        }

        // Préparer les données de profil et session
        $profile = [
            'genre' => $user['genre'] ?? null,
            'taille' => isset($user['taille']) ? $this->normalizeTaille((float) $user['taille']) : 0.0,
            'poids' => isset($user['poids']) ? (float) $user['poids'] : 0.0,
            'imc' => isset($user['imc']) ? (float) $user['imc'] : 0.0,
            'objectif' => $user['objectif'] ?? null,
        ];

        $session->set([
            'user_id' => $user['id_utilisateur'],
            'user_name' => trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')),
            'user_email' => $user['email'] ?? null,
            'user_role' => $user['role'] ?? 'utilisateur',
            'profile_completed' => !empty($user['objectif']),
            'profile' => $profile,
            'solde' => isset($user['solde']) ? (float) $user['solde'] : 0.0,
            'is_gold' => !empty($user['is_gold']),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Connexion réussie.');
    }

    public function registerStep1()
    {
        return view('inscription');
    }

    public function storeStep1()
    {
        $session = session();

        $data = [
            'nom' => trim((string) $this->request->getPost('nom')),
            'prenom' => trim((string) $this->request->getPost('prenom')),
            'email' => trim((string) $this->request->getPost('email')),
            'genre' => (string) $this->request->getPost('genre'),
            'password' => (string) $this->request->getPost('password'),
        ];

        if ($data['nom'] === '' || $data['email'] === '' || $data['password'] === '') {
            return redirect()->back()->with('error', 'Les champs nom, email et mot de passe sont obligatoires.');
        }

        $session->set('registration_step1', $data);

        return redirect()->to('/register/health')->with('success', 'Étape 1 enregistrée. Complétez maintenant les informations de santé.');
    }

    public function registerStep2()
    {
        if (! session()->has('registration_step1')) {
            return redirect()->to('/register');
        }

        return view('register_health');
    }

    public function storeStep2()
    {
        $session = session();
        $step1 = $session->get('registration_step1');

        if (! is_array($step1)) {
            return redirect()->to('/register');
        }

        $taille = $this->normalizeTaille((float) $this->request->getPost('taille'));
        $poids = (float) $this->request->getPost('poids');
        $objectif = (string) $this->request->getPost('objectif');

        if ($taille < 100 || $taille > 250 || $poids < 20 || $poids > 300 || $objectif === '') {
            return redirect()->back()->withInput()->with('error', 'La taille doit être comprise entre 100 et 250 cm et le poids entre 20 et 300 kg.');
        }

        $imc = round($poids / (($taille / 100) ** 2), 2);

        $userModel = new UtilisateurModel();
        $existingUser = $userModel->where('email', $step1['email'])->first();

        if (is_array($existingUser)) {
            return redirect()->back()->with('error', 'Cet email est déjà utilisé. Veuillez vous connecter ou choisir un autre email.');
        }

        $newUser = [
            'nom' => $step1['nom'],
            'prenom' => $step1['prenom'],
            'email' => $step1['email'],
            'mot_de_passe' => password_hash($step1['password'], PASSWORD_DEFAULT),
            'genre' => $step1['genre'],
            'taille' => $taille,
            'poids' => $poids,
            'imc' => $imc,
            'objectif' => $objectif,
            'solde' => 0,
            'is_gold' => 0,
            'role' => 'utilisateur',
        ];

        $id = $userModel->insert($newUser);

        if ($id === false) {
            return redirect()->back()->with('error', 'Impossible de créer le compte. Réessayez plus tard.');
        }

        $session->set([
            'user_id' => $id,
            'user_name' => $step1['nom'] . ' ' . ($step1['prenom'] ?? ''),
            'user_email' => $step1['email'],
            'user_role' => 'utilisateur',
            'profile_completed' => true,
            'profile' => [
                'genre' => $step1['genre'],
                'taille' => $taille,
                'poids' => $poids,
                'imc' => $imc,
                'objectif' => $objectif,
            ],
            'solde' => 0,
            'is_gold' => false,
        ]);

        $session->remove('registration_step1');

        return redirect()->to('/dashboard')->with('success', 'Profil complété et compte créé.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Vous êtes déconnecté.');
    }
}