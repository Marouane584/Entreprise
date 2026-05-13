<?php

namespace App\Controllers;

use App\Models\CodeRechargeModel;

class CodesController extends BaseController
{
    protected $codeModel;

    public function __construct()
    {
        $this->codeModel = new CodeRechargeModel();
    }

    /**
     * Affiche la liste de tous les codes
     */
    public function index()
    {
        $codes = $this->codeModel->findAll();

        return view('admin/codes/index', [
            'codes' => $codes,
        ]);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin/codes/create');
    }

    /**
     * Enregistre un nouveau code
     */
    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'code' => 'required|string|max_length[50]|is_unique[code_recharge.code]',
            'montant' => 'required|numeric|greater_than[0]',
            'date_expiration' => 'required|valid_date[Y-m-d]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'code' => strtoupper($this->request->getPost('code')),
            'montant' => (float) $this->request->getPost('montant'),
            'statut' => 'disponible',
            'date_expiration' => $this->request->getPost('date_expiration'),
        ];

        $this->codeModel->insert($data);

        return redirect()->to('/admin/codes')->with('success', 'Code créé avec succès.');
    }

    /**
     * Édite un code
     */
    public function edit(int $id)
    {
        $code = $this->codeModel->find($id);

        if (!$code) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/codes/edit', [
            'code' => $code,
        ]);
    }

    /**
     * Met à jour un code
     */
    public function update(int $id)
    {
        $code = $this->codeModel->find($id);

        if (!$code) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'montant' => 'required|numeric|greater_than[0]',
            'statut' => 'required|in_list[disponible,utilise,invalide,utilisé]',
            'date_expiration' => 'required|valid_date[Y-m-d]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'montant' => (float) $this->request->getPost('montant'),
            'statut' => $this->normalizeStatut((string) $this->request->getPost('statut')),
            'date_expiration' => $this->request->getPost('date_expiration'),
        ];

        $this->codeModel->update($id, $data);

        return redirect()->to('/admin/codes')->with('success', 'Code mis à jour avec succès.');
    }

    /**
     * Supprime un code
     */
    public function delete(int $id)
    {
        $code = $this->codeModel->find($id);

        if (!$code) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->codeModel->delete($id);

        return redirect()->to('/admin/codes')->with('success', 'Code supprimé avec succès.');
    }

    /**
     * Invalide un code
     */
    public function invalidate(int $id)
    {
        $code = $this->codeModel->find($id);

        if (!$code) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->codeModel->update($id, ['statut' => 'invalide']);

        return redirect()->to('/admin/codes')->with('success', 'Code invalidé.');
    }

    private function normalizeStatut(string $statut): string
    {
        $normalized = mb_strtolower(trim($statut));
        if ($normalized === 'utilisé') {
            return 'utilise';
        }

        return $normalized;
    }
}
