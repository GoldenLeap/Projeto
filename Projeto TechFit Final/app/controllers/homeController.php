<?php

require_once __DIR__ . '/../models/Planos.php';

function homeController(): void
{
    $planos = class_exists('Planos') ? Planos::getAll() : [];

    $homeCss    = asset('/assets/css/home.css');
    $utilityCss = asset('/assets/css/utility.css');
    $favicon    = asset('/assets/icons/favicon.ico');
    $homeJs     = asset('/assets/js/script.js');

    $data = [
        'titulo' => 'Página Inicial',
        'headExtras' => <<<HTML
            <link rel="stylesheet" href="$homeCss">
            <link rel="stylesheet" href="$utilityCss">
            <link rel="shortcut icon" href="$favicon" type="image/x-icon">
            <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
            <script src="$homeJs" defer></script>
        HTML,
        'planos' => $planos,
    ];

    render('homeView', $data['titulo'], $data);
}
