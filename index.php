<?php

// Router pour le serveur de développement PHP intégré
if (php_sapi_name() === 'cli-server') {
    $url = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . '/public' . $url['path'];
    
    // Servir les fichiers statiques (CSS, JS, images, etc.)
    if (is_file($file)) {
        return false;
    }
    
    // Masquer index.php de l'URL
    $_SERVER['REQUEST_URI'] = $url['path'];
    if (isset($url['query'])) {
        $_SERVER['REQUEST_URI'] .= '?' . $url['query'];
    }
}

// Charger le point d'entrée public
require __DIR__ . '/public/index.php';
