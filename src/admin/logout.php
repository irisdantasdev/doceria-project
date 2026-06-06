<?php
// ============================================================
//  logout.php — A Devolução do Crachá
//  Doces Lilás — Confeitaria
// ============================================================

session_start();

// 1. Apaga todas as variáveis de sessão da memória
session_unset();

// 2. Encerra a sessão oficial no servidor
session_destroy();

// 3. Apaga o cookie de sessão no navegador do cliente (boa prática)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 4. Redireciona para o login — sem o "crachá", a área restrita bloqueia o acesso
header('Location: login.php');
exit;
