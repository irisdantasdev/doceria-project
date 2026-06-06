<?php
// ============================================================
//  cadastro.php — Tela de Cadastro
//  Doces Lilás — Confeitaria
// ============================================================

session_start();

// Usuário já logado não precisa se cadastrar novamente
if (!empty($_SESSION['usuario_id'])) {
  header('Location: ../ecommerce/index.html');
  exit;
}

require_once '../../config.php';

$erro = '';
$sucesso = '';

// ── Processamento do formulário (POST) ──────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'] ?? '';
  $confirm = $_POST['confirmar'] ?? '';
  $termos = isset($_POST['termos']);

  // ── Validações ──────────────────────────────────────────
  if ($nome === '' || $email === '' || $senha === '') {
    $erro = 'Preencha todos os campos obrigatórios.';

  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = 'Informe um e-mail válido.';

  } elseif (strlen($senha) < 6) {
    $erro = 'A senha deve ter pelo menos 6 caracteres.';

  } elseif ($senha !== $confirm) {
    $erro = 'As senhas não coincidem. Por favor, verifique.';

  } elseif (!$termos) {
    $erro = 'Você precisa aceitar os termos de uso para continuar.';

  } else {

    $pdo = conectar();

    // Verifica se o e-mail já está cadastrado
    $check = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email LIMIT 1');
    $check->execute([':email' => $email]);

    if ($check->fetch()) {
      $erro = 'Este e-mail já está cadastrado. <a href="login.php">Faça login</a>.';
    } else {

      // Gera o hash seguro da senha (bcrypt via PASSWORD_DEFAULT)
      $hash = password_hash($senha, PASSWORD_DEFAULT);

      $insert = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)'
      );
      $insert->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $hash,
        ':tipo' => 'cliente',
      ]);

      // Redireciona para o login com mensagem de sucesso via query string
      header('Location: login.php?cadastro=ok&nome=' . urlencode($nome));
      exit;
    }
  }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doces Lilás — Cadastro</title>
  <link rel="stylesheet" href="../../css/global.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <style>
    html,
    body {
      height: 100%;
      overflow: hidden;
      margin: 0;
    }

    .page {
      height: 100%;
      padding: 0;
      overflow: hidden;
    }

    #register-screen {
      padding: 24px 32px;
    }

    #register-screen h1 {
      font-size: 22px;
      margin: 0 0 12px;
    }

    #register-screen .form {
      gap: 8px;
    }

    #register-screen .input-wrap input {
      padding-top: 10px;
      padding-bottom: 10px;
      font-size: 13px;
    }

    #register-screen .field .label-text {
      margin-bottom: 3px;
      font-size: 13px;
    }

    #register-screen .btn-primary {
      padding: 11px;
      margin-top: 2px;
    }

    #register-screen .checkbox-group {
      margin: 2px 0;
    }
  </style>
</head>

<body>
  <main class="page" style="min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <section class="card" id="register-screen">

      <h1>Cadastro</h1>

      <?php if ($erro !== ''): ?>
        <p class="msg-erro"><?= $erro /* pode conter link — não escapamos aqui */ ?></p>
      <?php endif; ?>

      <form method="POST" action="cadastro.php" class="form">

        <label class="field">
          <span class="label-text">Nome Completo</span>
          <div class="input-wrap">
            <input type="text" name="nome" placeholder="Digite seu nome completo"
              value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3.3 0-9.8 1.7-9.8 5v1.3h19.6V19.4c0-3.3-6.5-5-9.8-5z" />
              </svg>
            </span>
          </div>
        </label>

        <label class="field">
          <span class="label-text">E-mail</span>
          <div class="input-wrap">
            <input type="email" name="email" placeholder="Digite seu e-mail"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email" />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
              </svg>
            </span>
          </div>
        </label>

        <label class="field">
          <span class="label-text">Senha</span>
          <div class="input-wrap">
            <input type="password" name="senha" placeholder="••••••••" required autocomplete="new-password" />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M17 8h-1V6c0-2.8-2.2-5-5-5S6 3.2 6 6v2H5c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8c0-1.1-.9-2-2-2zM9 6c0-1.7 1.3-3 3-3s3 1.3 3 3v2H9V6zm3 9.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5z" />
              </svg>
            </span>
          </div>
        </label>

        <label class="field">
          <span class="label-text">Confirmar Senha</span>
          <div class="input-wrap">
            <input type="password" name="confirmar" placeholder="••••••••" required autocomplete="new-password" />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M17 8h-1V6c0-2.8-2.2-5-5-5S6 3.2 6 6v2H5c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8c0-1.1-.9-2-2-2zM9 6c0-1.7 1.3-3 3-3s3 1.3 3 3v2H9V6zm3 9.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5z" />
              </svg>
            </span>
          </div>
        </label>

        <div class="checkbox-group">
          <input type="checkbox" id="termos" name="termos" <?= isset($_POST['termos']) ? 'checked' : '' ?> />
          <label for="termos">Aceito termos de uso</label>
        </div>

        <button type="submit" class="btn-primary">CADASTRAR</button>
      </form>

      <div class="links">
        <p style="text-align:center; margin-top:16px; font-size:14px; color:#5c3b65;">
          Já tem conta?
          <a href="login.php" style="text-decoration:underline; color:#5c3b65;">Login</a>
        </p>
      </div>

    </section>
  </main>
</body>

</html>