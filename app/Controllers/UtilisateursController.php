<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;

class UtilisateursController extends BaseController
{
    protected $utilisateurModel;

    public function __construct()
    {
        $this->utilisateurModel = new UtilisateurModel();
    }

    public function index()
    {
        $utilisateurs = $this->utilisateurModel->findAll();

        return view('admin/utilisateurs/index', [
            'utilisateurs' => $utilisateurs,
        ]);
    }

    public function create()
    {
        return view('admin/utilisateurs/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]',
            'prenom' => 'required|string|max_length[100]',
            'email' => 'required|valid_email|is_unique[utilisateur.email]',
            'mot_de_passe' => 'required|string|min_length[6]',
            'genre' => 'required|string|max_length[20]',
            'taille' => 'required|decimal',
            'poids' => 'required|decimal',
            'imc' => 'required|decimal',
            'objectif' => 'required|string|max_length[50]',
            'solde' => 'required|decimal',
            'is_gold' => 'permit_empty|in_list[0,1]',
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->utilisateurModel->insert([
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request->getPost('prenom'),
            'email' => $this->request->getPost('email'),
            'mot_de_passe' => password_hash($this->request->getPost('mot_de_passe'), PASSWORD_DEFAULT),
            'genre' => $this->request->getPost('genre'),
            'taille' => $this->request->getPost('taille'),
            'poids' => $this->request->getPost('poids'),
            'imc' => $this->request->getPost('imc'),
            'objectif' => $this->request->getPost('objectif'),
            'solde' => $this->request->getPost('solde'),
            'is_gold' => $this->request->getPost('is_gold') ?? 0,
            'role' => 'utilisateur',
        ]);

        return redirect()->to('/admin/utilisateurs')->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(int $id)
    {
        $utilisateur = $this->utilisateurModel->find($id);

        if (! $utilisateur) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/utilisateurs/show', [
            'utilisateur' => $utilisateur,
        ]);
    }
}
