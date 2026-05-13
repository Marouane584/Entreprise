<?php

namespace App\Controllers;

use App\Models\ActiviteSportiveModel;

class ActivitesController extends BaseController
{
    protected $activiteModel;

    public function __construct()
    {
        $this->activiteModel = new ActiviteSportiveModel();
    }

    /**
     * Affiche la liste de toutes les activités
     */
    public function index()
    {
        $activites = $this->activiteModel->findAll();

        return view('admin/activites/index', [
            'activites' => $activites,
        ]);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin/activites/create');
    }

    /**
     * Enregistre une nouvelle activité
     */
    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]',
            'description' => 'required|string',
            'duree_minutes' => 'required|integer|greater_than[0]',
            'calories' => 'required|integer|greater_than[0]',
            'niveau' => 'required|string',
            'objectif' => 'required|string',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nom' => $this->request->getPost('nom'),
            'description' => $this->request->getPost('description'),
            'duree_minutes' => (int) $this->request->getPost('duree_minutes'),
            'calories' => (int) $this->request->getPost('calories'),
            'niveau' => $this->request->getPost('niveau'),
            'objectif' => $this->request->getPost('objectif'),
        ];

        $this->activiteModel->insert($data);

        return redirect()->to('/admin/activites')->with('success', 'Activité créée avec succès.');
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(int $id)
    {
        $activite = $this->activiteModel->find($id);

        if (!$activite) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/activites/edit', [
            'activite' => $activite,
        ]);
    }

    /**
     * Met à jour une activité
     */
    public function update(int $id)
    {
        $activite = $this->activiteModel->find($id);

        if (!$activite) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]',
            'description' => 'required|string',
            'duree_minutes' => 'required|integer|greater_than[0]',
            'calories' => 'required|integer|greater_than[0]',
            'niveau' => 'required|string',
            'objectif' => 'required|string',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nom' => $this->request->getPost('nom'),
            'description' => $this->request->getPost('description'),
            'duree_minutes' => (int) $this->request->getPost('duree_minutes'),
            'calories' => (int) $this->request->getPost('calories'),
            'niveau' => $this->request->getPost('niveau'),
            'objectif' => $this->request->getPost('objectif'),
        ];

        $this->activiteModel->update($id, $data);

        return redirect()->to('/admin/activites')->with('success', 'Activité mise à jour avec succès.');
    }

    /**
     * Supprime une activité
     */
    public function delete(int $id)
    {
        $activite = $this->activiteModel->find($id);

        if (!$activite) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->activiteModel->delete($id);

        return redirect()->to('/admin/activites')->with('success', 'Activité supprimée avec succès.');
    }
}
