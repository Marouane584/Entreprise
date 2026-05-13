<?php

namespace App\Controllers;

use App\Models\ParametreModel;

class ParametresController extends BaseController
{
    protected $paramModel;

    public function __construct()
    {
        $this->paramModel = new ParametreModel();
    }

    /**
     * Affiche la liste de tous les paramètres
     */
    public function index()
    {
        $parametres = $this->paramModel->findAll();

        return view('admin/parametres/index', [
            'parametres' => $parametres,
        ]);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin/parametres/create');
    }

    /**
     * Enregistre un nouveau paramètre
     */
    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]|is_unique[parametre.nom]',
            'valeur' => 'required|string|max_length[100]',
            'description' => 'string',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nom' => $this->request->getPost('nom'),
            'valeur' => $this->request->getPost('valeur'),
            'description' => $this->request->getPost('description') ?? null,
        ];

        $this->paramModel->insert($data);

        return redirect()->to('/admin/parametres')->with('success', 'Paramètre créé avec succès.');
    }

    /**
     * Édite un paramètre
     */
    public function edit(int $id)
    {
        $param = $this->paramModel->find($id);

        if (!$param) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/parametres/edit', [
            'param' => $param,
        ]);
    }

    /**
     * Met à jour un paramètre
     */
    public function update(int $id)
    {
        $param = $this->paramModel->find($id);

        if (!$param) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'valeur' => 'required|string|max_length[100]',
            'description' => 'string',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'valeur' => $this->request->getPost('valeur'),
            'description' => $this->request->getPost('description') ?? null,
        ];

        $this->paramModel->update($id, $data);

        return redirect()->to('/admin/parametres')->with('success', 'Paramètre mis à jour avec succès.');
    }

    /**
     * Supprime un paramètre
     */
    public function delete(int $id)
    {
        $param = $this->paramModel->find($id);

        if (!$param) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->paramModel->delete($id);

        return redirect()->to('/admin/parametres')->with('success', 'Paramètre supprimé avec succès.');
    }
}
