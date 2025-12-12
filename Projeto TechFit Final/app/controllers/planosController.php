<?php 

require_once __DIR__ . '/../models/Planos.php';

function planosController(): void
{
    $planos = Planos::getAll();

    $css = asset('/assets/css/Login_Cadastro.css');

    $data = [
        'titulo' => 'Planos',
        'planos' => $planos,
        'headExtras' => '<link rel="stylesheet" href="' . htmlspecialchars($css) . '">' 
    ];

    render('planosView', $data['titulo'], $data);
}
