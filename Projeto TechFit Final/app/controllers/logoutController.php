<?php

function logoutController(): void
{
    // bootstrap já carrega authHelper.php, então logout() está disponível
    logout('/login');
}
