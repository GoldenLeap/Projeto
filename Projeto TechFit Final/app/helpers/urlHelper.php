<?php

/**
 * Retorna o base path da aplicação (quando rodando em subdiretório).
 * Ex.: SCRIPT_NAME=/meuApp/public/index.php -> base=/meuApp/public
 * Em php -S com -t public, normalmente retorna ''.
 */
function base_path(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(dirname($scriptName), '/');

    // dirname("/index.php") => "/"; tratamos como vazio.
    if ($dir === '/' || $dir === '.') {
        return '';
    }

    return $dir;
}

/**
 * Monta uma URL absoluta a partir do base_path.
 * Aceita também querystring no $path (ex.: /login?return_to=/foo).
 */
function url(string $path = '/'): string
{
    if ($path === '') {
        $path = '/';
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    return base_path() . $path;
}

/**
 * Alias para assets.
 */
function asset(string $path): string
{
    return url($path);
}

/**
 * Redirect padronizado.
 */
function redirect(string $path, int $status = 302): void
{
    header('Location: ' . url($path), true, $status);
    exit;
}
