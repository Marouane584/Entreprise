<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NormalizedDemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $demoPassword = password_hash('password123', PASSWORD_DEFAULT);

        $users = [
            [
                'nom' => 'Admin',
                'prenom' => 'System',
                'email' => 'admin@app.com',
                'password' => $demoPassword,
                'role' => 'admin',
                'porte_monnaie' => 0.00,
            ],
            [
                'nom' => 'Alice',
                'prenom' => 'Demo',
                'email' => 'alice@app.com',
                'password' => $demoPassword,
                'role' => 'user',
                'porte_monnaie' => 50.00,
            ],
            [
                'nom' => 'Bob',
                'prenom' => 'Demo',
                'email' => 'bob@app.com',
                'password' => $demoPassword,
                'role' => 'user',
                'porte_monnaie' => 0.00,
            ],
            [
                'nom' => 'Charlie',
                'prenom' => 'Demo',
                'email' => 'charlie@app.com',
                'password' => $demoPassword,
                'role' => 'user',
                'porte_monnaie' => 100.00,
            ],
            [
                'nom' => 'Diane',
                'prenom' => 'Demo',
                'email' => 'diane@app.com',
                'password' => $demoPassword,
                'role' => 'user',
                'porte_monnaie' => 20.00,
            ],
        ];

        $userIds = [];

        foreach ($users as $user) {
            $this->db->table('users')->insert([
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'password' => $user['password'],
                'role' => $user['role'],
                'porte_monnaie' => $user['porte_monnaie'],
                'created_at' => $now,
            ]);

            $userIds[$user['email']] = $this->db->insertID();
        }

        $regimes = [
            [
                'nom' => 'Keto',
                'description' => 'Régime pauvre en glucides et riche en graisses pour favoriser la cétose.',
                'viande_pourcent' => 50,
                'poisson_pourcent' => 20,
                'volaille_pourcent' => 30,
                'durations' => [
                    [30, 79.90, -4.00],
                    [60, 149.90, -8.00],
                    [90, 209.90, -12.00],
                ],
            ],
            [
                'nom' => 'Méditerranéen',
                'description' => 'Alimentation équilibrée inspirée des habitudes méditerranéennes.',
                'viande_pourcent' => 20,
                'poisson_pourcent' => 50,
                'volaille_pourcent' => 30,
                'durations' => [
                    [30, 69.90, -1.50],
                    [60, 129.90, -3.00],
                    [90, 189.90, -4.50],
                ],
            ],
            [
                'nom' => 'Végétarien High-Protein',
                'description' => 'Programme végétarien enrichi en protéines pour un apport soutenu.',
                'viande_pourcent' => 0,
                'poisson_pourcent' => 0,
                'volaille_pourcent' => 100,
                'durations' => [
                    [30, 59.90, 0.50],
                    [60, 109.90, 1.00],
                    [90, 159.90, 1.50],
                ],
            ],
            [
                'nom' => 'Prise de Masse',
                'description' => 'Régime calorique conçu pour accompagner une prise de poids maîtrisée.',
                'viande_pourcent' => 60,
                'poisson_pourcent' => 10,
                'volaille_pourcent' => 30,
                'durations' => [
                    [30, 89.90, 3.00],
                    [60, 169.90, 6.50],
                    [90, 239.90, 10.00],
                ],
            ],
            [
                'nom' => 'Détox',
                'description' => 'Programme léger pour relancer de bonnes habitudes alimentaires.',
                'viande_pourcent' => 10,
                'poisson_pourcent' => 60,
                'volaille_pourcent' => 30,
                'durations' => [
                    [30, 64.90, -2.00],
                    [60, 119.90, -4.00],
                    [90, 174.90, -6.00],
                ],
            ],
        ];

        foreach ($regimes as $regime) {
            $this->db->table('regimes')->insert([
                'nom' => $regime['nom'],
                'description' => $regime['description'],
                'viande_pourcent' => $regime['viande_pourcent'],
                'poisson_pourcent' => $regime['poisson_pourcent'],
                'volaille_pourcent' => $regime['volaille_pourcent'],
                'created_at' => $now,
            ]);

            $regimeId = $this->db->insertID();

            foreach ($regime['durations'] as [$dureeJours, $prix, $variationPoids]) {
                $this->db->table('regime_durees_prix')->insert([
                    'regime_id' => $regimeId,
                    'duree_jours' => $dureeJours,
                    'prix' => $prix,
                    'variation_poids' => $variationPoids,
                ]);
            }
        }

        $activities = [
            ['Musculation', 'Renforcement musculaire complet.', 400],
            ['Course à pied', 'Travail cardio dynamique et progressif.', 600],
            ['Natation', 'Activité complète à faible impact articulaire.', 500],
            ['Yoga', 'Séance douce pour souplesse et respiration.', 200],
            ['HIIT', 'Entraînement fractionné à haute intensité.', 700],
        ];

        foreach ($activities as [$name, $description, $calories]) {
            $this->db->table('activites_sportives')->insert([
                'nom' => $name,
                'description' => $description,
                'calories_estimees' => $calories,
                'created_at' => $now,
            ]);
        }

        $codes = [
            ['CODE10VAL', 10.00, 'non_utilise', null],
            ['CODE20VAL', 20.00, 'non_utilise', null],
            ['PROMO50', 50.00, 'non_utilise', null],
            ['GIFT15', 15.00, 'utilise', $userIds['alice@app.com']],
            ['WELCOME10', 10.00, 'utilise', $userIds['charlie@app.com']],
            ['CODE25A', 25.00, 'non_utilise', null],
            ['CODE25B', 25.00, 'non_utilise', null],
            ['CODE30A', 30.00, 'non_utilise', null],
            ['CODE30B', 30.00, 'non_utilise', null],
            ['MEGA75', 75.00, 'utilise', $userIds['charlie@app.com']],
            ['CODE40', 40.00, 'non_utilise', null],
            ['CODE5A', 5.00, 'non_utilise', null],
            ['CODE5B', 5.00, 'non_utilise', null],
            ['CODE5C', 5.00, 'utilise', $userIds['diane@app.com']],
            ['BONUS100', 100.00, 'non_utilise', null],
        ];

        foreach ($codes as [$code, $value, $status, $usedBy]) {
            $this->db->table('codes_porte_monnaie')->insert([
                'code' => $code,
                'valeur' => $value,
                'statut' => $status,
                'utilise_par' => $usedBy,
                'date_utilisation' => $status === 'utilise' ? $now : null,
                'created_at' => $now,
            ]);
        }

        $parameters = [
            ['nom_app', 'Régime Alimentaire'],
            ['taux_tva', '20'],
            ['devise', 'EUR'],
            ['gold_price', '49.90'],
            ['gold_discount', '15'],
        ];

        foreach ($parameters as [$key, $value]) {
            $this->db->table('parametres')->insert([
                'cle' => $key,
                'valeur' => $value,
                'created_at' => $now,
            ]);
        }
    }
}