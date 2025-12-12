<?php

require_once __DIR__ . '/../app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalizar base do script para que a rota funcione mesmo quando o index.php
// aparece na URL (ex: /meuProjeto/public/index.php)
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']); // ex: /meuProjeto/public/index.php
$baseDir = rtrim(str_replace('index.php', '', $scriptName), '/'); // ex: /meuProjeto/public

if ($baseDir !== '' && strpos($path, $baseDir) === 0) {
    $uri = substr($path, strlen($baseDir));
} else {
    $uri = $path;
}

// garantir formato '/segment' ou '' para raiz
$uri = '/' . ltrim($uri, '/');
$uri = rtrim($uri, '/');
if ($uri === '/index.php' || $uri === '/index.php/') {
    $uri = '';
}
// raiz vazia representada por string vazia (combina com rota '')
if ($uri === '/') {
    $uri = '';
}

$routes = [
    ''           => '../app/controllers/homeController.php',
    '/profile'   => '../app/controllers/profileController.php',
    '/instrutor' => '../app/controllers/instrutorController.php',

    // auth via MVC (controllers + views)
    '/login'     => '../app/controllers/loginController.php',
    '/cadastro'  => '../app/controllers/loginController.php',
    '/logout'    => '../app/controllers/logoutController.php',

    '/aulas'          => '../app/controllers/aulasController.php',
    '/aulas/agendar'  => '../app/controllers/aulasController.php',
    '/comunicados'    => '../app/controllers/comunicadoPublicController.php',
    '/adm/comunicados'=> '../app/controllers/comunicadoAdmController.php',
    '/admin'          => '../app/controllers/adminController.php',
    '/admin/painel'   => '../app/controllers/adminController.php',
    '/admin/usuarios' => '../app/controllers/adminController.php',
    '/sobre'          => '../app/controllers/sobreController.php',
    '/contato'        => '../app/controllers/contatoController.php',

    // pages ainda em public/
    '/recuperar_senha' => 'recuperar_senha.php',
    '/pagamento'       => 'pagamento.php',
    '/pagamentos'      => 'pagamentos.php',

    '/ticket'     => '../app/controllers/ticketController.php',
    '/meutickets' => '../app/controllers/meuticketsController.php',
    '/planos'     => '../app/controllers/planosController.php',
];

if (array_key_exists($uri, $routes)) {
    // incluir arquivo de rota. arquivos públicos (como páginas) irão produzir saída direta;
    // controllers devem exportar uma função com o mesmo nome do arquivo para serem chamadas.
    require_once $routes[$uri];

    $controller = basename($routes[$uri], '.php');
    $function   = $controller;

    if (function_exists($function)) {
        // executa controller se definido
        $function();
    } else {
        // arquivo incluído provavelmente já imprimiu o conteúdo (página estática)
        // simplesmente encerrar para evitar enviar códigos HTTP após saída
        exit;
    }
} else {
    http_response_code(404);
    echo "Página não encontrada.";
}