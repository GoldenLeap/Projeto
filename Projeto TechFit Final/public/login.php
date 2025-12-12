<?php
// Arquivo legado. Mantido apenas para compatibilidade.
// A lógica de login agora fica em /login (controller + view).

$returnTo = $_GET['return_to'] ?? '';

$dest = '/login';
if (is_string($returnTo) && $returnTo !== '') {
    $dest .= '?return_to=' . urlencode($returnTo);
}

header('Location: ' . $dest, true, 302);
exit;
