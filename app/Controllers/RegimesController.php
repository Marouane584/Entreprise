<?php

namespace App\Controllers;

use App\Models\RegimeModel;

class RegimesController extends BaseController
{
    protected $regimeModel;
    private const OBJECTIFS = [
        'augmenter_mon_poids',
        'reduire_mon_poids',
        'atteindre_mon_imc_ideal',
    ];

    public function __construct()
    {
        $this->regimeModel = new RegimeModel();
    }

    /**
     * Affiche la liste de tous les régimes
     */
    public function index()
    {
        $regimes = $this->regimeModel->findAll();

        return view('admin/regimes/index', [
            'regimes' => $regimes,
        ]);
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin/regimes/create');
    }

    /**
     * Enregistre un nouveau régime
     */
    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]',
            'description' => 'required|string',
            'objectif' => 'required|in_list[' . implode(',', self::OBJECTIFS) . ']',
            'duree_jours' => 'required|integer|greater_than[0]',
            'prix' => 'required|numeric|greater_than[0]',
            'variation_poids' => 'permit_empty|numeric|greater_than_equal_to[-50]|less_than_equal_to[50]',
            'pourcentage_viande' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'pourcentage_poisson' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'pourcentage_volaille' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = $this->normalizeRegimeData();

        $compositionError = $this->validateComposition($data);
        if ($compositionError !== null) {
            return redirect()->back()->withInput()->with('errors', ['composition' => $compositionError]);
        }

        $this->regimeModel->insert($data);

        return redirect()->to('/admin/regimes')->with('success', 'Régime créé avec succès.');
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(int $id)
    {
        $regime = $this->regimeModel->find($id);

        if (!$regime) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/regimes/edit', [
            'regime' => $regime,
        ]);
    }

    /**
     * Met à jour un régime
     */
    public function update(int $id)
    {
        $regime = $this->regimeModel->find($id);

        if (!$regime) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nom' => 'required|string|max_length[100]',
            'description' => 'required|string',
            'objectif' => 'required|in_list[' . implode(',', self::OBJECTIFS) . ']',
            'duree_jours' => 'required|integer|greater_than[0]',
            'prix' => 'required|numeric|greater_than[0]',
            'variation_poids' => 'permit_empty|numeric|greater_than_equal_to[-50]|less_than_equal_to[50]',
            'pourcentage_viande' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'pourcentage_poisson' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
            'pourcentage_volaille' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = $this->normalizeRegimeData();

        $compositionError = $this->validateComposition($data);
        if ($compositionError !== null) {
            return redirect()->back()->withInput()->with('errors', ['composition' => $compositionError]);
        }

        $this->regimeModel->update($id, $data);

        return redirect()->to('/admin/regimes')->with('success', 'Régime mis à jour avec succès.');
    }

    /**
     * Supprime un régime
     */
    public function delete(int $id)
    {
        $regime = $this->regimeModel->find($id);

        if (!$regime) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->regimeModel->delete($id);

        return redirect()->to('/admin/regimes')->with('success', 'Régime supprimé avec succès.');
    }

    private function normalizeRegimeData(): array
    {
        $variationRaw = $this->request->getPost('variation_poids');

        return [
            'nom' => trim((string) $this->request->getPost('nom')),
            'description' => trim((string) $this->request->getPost('description')),
            'objectif' => (string) $this->request->getPost('objectif'),
            'duree_jours' => (int) $this->request->getPost('duree_jours'),
            'prix' => (float) $this->request->getPost('prix'),
            'variation_poids' => $variationRaw === '' || $variationRaw === null ? 0.0 : (float) $variationRaw,
            'pourcentage_viande' => (float) $this->request->getPost('pourcentage_viande'),
            'pourcentage_poisson' => (float) $this->request->getPost('pourcentage_poisson'),
            'pourcentage_volaille' => (float) $this->request->getPost('pourcentage_volaille'),
        ];
    }

    private function validateComposition(array $data): ?string
    {
        $sum = (float) $data['pourcentage_viande'] + (float) $data['pourcentage_poisson'] + (float) $data['pourcentage_volaille'];

        if (abs($sum - 100.0) > 0.01) {
            return 'La somme des pourcentages viande/poisson/volaille doit être égale à 100%.';
        }

        return null;
    }
}
