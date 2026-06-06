<?php
// ============================================================
//  config.php — Ponte de Comunicação com o Banco de Dados
//  Doces Lilás — Confeitaria
// ============================================================

// Credenciais do banco (padrão XAMPP)
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_login');
define('DB_USER', 'root');
define('DB_PASS', '');         // No XAMPP a senha padrão é vazia
define('DB_CHARSET', 'utf8mb4');

/**
 * Retorna uma conexão PDO reutilizável.
 * Em caso de erro lança uma exceção — capturada nos arquivos que usam esta função.
 */
function conectar(): PDO {
    static $pdo = null;          // guarda a conexão para não criar duas vezes

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST
             . ';dbname=' . DB_NAME
             . ';charset=' . DB_CHARSET;

        $opcoes = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        } catch (PDOException $e) {
            // Mensagem amigável para o usuário; detalhes ficam no log do servidor
            error_log('Erro ao conectar ao banco: ' . $e->getMessage());
            die('<p style="font-family:sans-serif;color:#8b5fbf;text-align:center;margin-top:40px;">'
              . '⚠️ Erro ao conectar com o banco de dados. Tente novamente mais tarde.</p>');
        }
    }

    return $pdo;
}
