<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerStep1');
$routes->post('register/step1', 'AuthController::storeStep1');
$routes->get('register/health', 'AuthController::registerStep2');
$routes->post('register/health', 'AuthController::storeStep2');
$routes->get('logout', 'AuthController::logout');

$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

$routes->post('dashboard/buy', 'DashboardController::purchaseRegime', ['filter' => 'auth']);

$routes->get('dashboard/bmi', 'DashboardController::bmi', ['filter' => 'auth']);
$routes->get('dashboard/objectifs', 'DashboardController::objectives', ['filter' => 'auth']);
$routes->post('dashboard/objectifs', 'DashboardController::updateObjective', ['filter' => 'auth']);

$routes->get('dashboard/select-regime', 'DashboardController::selectRegimen', ['filter' => 'auth']);
$routes->get('dashboard/select-activite', 'DashboardController::selectActivite', ['filter' => 'auth']);

$routes->post('dashboard/save-program', 'DashboardController::saveProgram', ['filter' => 'auth']);

$routes->get('dashboard/export-pdf', 'DashboardController::exportPdf', ['filter' => 'auth']);

$routes->get('wallet', 'WalletController::index', ['filter' => 'auth']);
$routes->post('wallet/recharge', 'WalletController::recharge', ['filter' => 'auth']);

$routes->get('gold', 'GoldController::index', ['filter' => 'auth']);
$routes->post('gold/subscribe', 'GoldController::subscribe', ['filter' => 'auth']);

$routes->get('admin/login', 'AdminAuth::loginForm');
$routes->post('admin/login', 'AdminAuth::login');
$routes->get('admin/logout', 'AdminAuth::logout');

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'AdminController::dashboard');
    $routes->get('dashboard', 'AdminController::dashboard');
    
    // CRUD Régimes
    $routes->get('regimes', 'RegimesController::index');
    $routes->get('regimes/create', 'RegimesController::create');
    $routes->post('regimes/store', 'RegimesController::store');
    $routes->get('regimes/(:num)/edit', 'RegimesController::edit/$1');
    $routes->post('regimes/(:num)/update', 'RegimesController::update/$1');
    $routes->post('regimes/(:num)/delete', 'RegimesController::delete/$1');
    
    // CRUD Activités Sportives
    $routes->get('activites', 'ActivitesController::index');
    $routes->get('activites/create', 'ActivitesController::create');
    $routes->post('activites/store', 'ActivitesController::store');
    $routes->get('activites/(:num)/edit', 'ActivitesController::edit/$1');
    $routes->post('activites/(:num)/update', 'ActivitesController::update/$1');
    $routes->post('activites/(:num)/delete', 'ActivitesController::delete/$1');
    
    // CRUD Codes Recharge
    $routes->get('codes', 'CodesController::index');
    $routes->get('codes/create', 'CodesController::create');
    $routes->post('codes/store', 'CodesController::store');
    $routes->get('codes/(:num)/edit', 'CodesController::edit/$1');
    $routes->post('codes/(:num)/update', 'CodesController::update/$1');
    $routes->post('codes/(:num)/delete', 'CodesController::delete/$1');
    $routes->post('codes/(:num)/invalidate', 'CodesController::invalidate/$1');
    
    // CRUD Paramètres
    $routes->get('parametres', 'ParametresController::index');
    $routes->get('parametres/create', 'ParametresController::create');
    $routes->post('parametres/store', 'ParametresController::store');
    $routes->get('parametres/(:num)/edit', 'ParametresController::edit/$1');
    $routes->post('parametres/(:num)/update', 'ParametresController::update/$1');
    $routes->post('parametres/(:num)/delete', 'ParametresController::delete/$1');

    $routes->get('utilisateurs', 'UtilisateursController::index');
    $routes->get('utilisateurs/create', 'UtilisateursController::create');
    $routes->post('utilisateurs/store', 'UtilisateursController::store');
    $routes->get('utilisateurs/(:num)', 'UtilisateursController::show/$1');

    // Historique des paiements Gold
    $routes->get('paiements-gold', 'PaiementsGoldController::index');

    // Historique des achats de régimes
    $routes->get('achats', 'AchatsController::index');
});
