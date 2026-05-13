# TODO — Système RH Interne · Entreprise TechMada

> **Stack :** CodeIgniter 4 · MySQL · 3 rôles · Sessions natives  
> **Durée cible : 4h en binôme**  
> Légende : **gras** = obligatoire · normal = bonus si le temps le permet



## 0. Setup & BDD

- **Initialiser projet CI4** (`composer create-project codeigniter4/appstarter`)
- **Configurer `.env`** (DB, baseURL, CI_ENVIRONMENT)
- **Migrations — 5 tables :**
  - `employees` : id, nom, email, password, role, department_id, date_embauche, actif (0/1)
  - `departments` : id, nom
  - `types_conge` : id, libelle, jours_annuels, deductible (0/1)
  - `soldes` : id, employe_id (FK), type_conge_id (FK), annee, jours_attribues, jours_pris — *(restant = attribués − pris, jamais stocké)*
  - `conges` : id, employe_id (FK), type_conge_id (FK), date_debut, date_fin, nb_jours, motif, statut, commentaire_rh, created_at, traite_par (FK→employees)
- **Seeder :** 1 admin, 2 employés, 3 types de congé, soldes initialisés
- **Lancer :** `php spark migrate && php spark db:seed`

---

## 1. Authentification & Rôles

- **`session_start` / `password_hash()` obligatoires**
- **Filtre `AuthFilter`** sur toutes les routes protégées
- **3 groupes de routes :** `/employe`, `/rh`, `/admin`
- **Vérification du rôle dans chaque contrôleur** (pas que dans le filtre)
- **CSRF actif** sur tous les formulaires POST

---

## 2. Rôle : Employé

- **Connexion / Déconnexion**
- **Soumettre une demande de congé** (type, dates, motif)
- **Consulter ses propres demandes et leurs statuts**
- **Voir son solde de congés restant par type** (`jours_attribues - jours_pris`)
- Annuler une demande encore en attente
- Modifier son profil (nom, mot de passe)

---

## 3. Rôle : Responsable RH

- **Voir toutes les demandes en attente**
- **Approuver ou refuser** (commentaire optionnel)
- **MAJ solde à l'approbation uniquement :**
  ```sql
  UPDATE soldes SET jours_pris = jours_pris + nb_jours
  WHERE employe_id = ? AND type_conge_id = ? AND annee = ?
  ```
- **Vérifier avant d'approuver :** `jours_pris + nb_jours_demandés ≤ jours_attribués` → erreur si solde insuffisant
- **Si refus ou annulation post-approbation :** remettre `jours_pris = jours_pris - nb_jours`
- Filtrer les demandes par département ou statut
- Voir le solde de chaque employé

---

## 4. Rôle : Administrateur

- **CRUD employés** (créer, éditer, désactiver)
- **CRUD départements et types de congé**
- **Tableau de bord : absences du mois en cours**
- Initialiser / ajuster le solde annuel d'un employé
- Voir l'historique complet de toutes les demandes

---

## 5. Logique Métier — Calcul des jours

- **`nb_jours` = jours ouvrables uniquement** (exclure week-ends) via `date_diff()` ou Carbon
- **Bloquer si** `date_debut > date_fin` (message flash explicite)
- **Bloquer si solde insuffisant** (message flash explicite)
- **Bloquer les chevauchements** : pas 2 demandes actives aux mêmes dates
- Simplification possible : compter tous les jours calendaires si jours ouvrables trop complexe
- **Workflow statuts :** `en_attente` → `approuvée` (solde déduit) | `refusée` (solde intact)
- Le solde est déduit **uniquement à l'approbation**, jamais à la soumission

---

## 6. Routing & Structure CI4

- **Pattern PRG** (Post → Redirect → Get) après toute écriture
- **`flashdata` CI4** pour tous les messages succès/erreur
- **Layout partagé** : `layout/app.php` + sidebar selon rôle
- **Vues séparées** : `employe/`, `rh/`, `admin/`
- **Aucun JavaScript métier** — tout côté serveur
- **Query Builder uniquement**, pas de SQL brut

---

## 7. Modèles & Données

- **1 Model CI4 par table** avec règles de validation
- **Migrations dans l'ordre** : departments → types_conge → employees → soldes → conges
- Calcul `nb_jours` via `date_diff()` ou Carbon dans le modèle/contrôleur

---

## 8. UI / Vues

- **Layout commun** avec navigation par rôle
- **Formulaire de demande de congé**
- **Liste des demandes** (employé / RH / admin)
- **Tableau de bord admin** (absences du mois)
- **Messages flash** (succès / erreur) sur toutes les actions

---

## 9. Livrables attendus

- Code source complet (structure CI4 standard)
- `php spark migrate && php spark db:seed` suffit à initialiser
- Les 4 fonctionnalités obligatoires employé opérationnelles
- Les 4 fonctionnalités obligatoires RH opérationnelles (dont MAJ solde)
- Les 3 fonctionnalités obligatoires admin opérationnelles
- **README** : instructions + compte admin + compte employé de test