<?php
declare(strict_types=1);

/**
 * Configuration générale de l'application.
 */

return [
    // Nom de l'application
    'app_name' => 'Touche pas au Klaxon',

    // Activer/désactiver le mode debug
    // (utile si tu veux masquer les erreurs en production)
    'debug' => true,

    // Paramètres de sessions
    'session' => [
        'name' => 'tpak_session',
        'lifetime' => 3600, // 1h
    ],

    // Plus tard : paramètres Bootstrap / Sass
    // 'theme_colors' => [...],
];
