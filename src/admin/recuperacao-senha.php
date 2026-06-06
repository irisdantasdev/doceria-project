<?php
// ============================================================
//  recuperacao-senha.php — Recuperação de Senha
//  Doces Lilás — Confeitaria
// ============================================================

session_start();
require_once '../config.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');

  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = 'Informe um e-mail válido.';
  } else {

    $pdo = conectar();
    $stmt = $pdo->prepare('SELECT id, nome FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    // Por segurança exibimos a mesma mensagem independente de o e-mail existir
    // (evita enumeração de usuários)
    $sucesso = 'Se este e-mail estiver cadastrado, você receberá as instruções em breve.';

    /*
     * ── Aqui você integraria um serviço de e-mail real ──────────────
     * Exemplo com PHPMailer (disponível via Composer):
     *
     * if ($usuario) {
     *     $token = bin2hex(random_bytes(32));
     *     // Salvar $token e validade na tabela `password_resets`
     *     // Enviar e-mail com link: login.php?token=$token
     * }
     * ────────────────────────────────────────────────────────────────
     */
  }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doces Lilás — Recuperação de Senha</title>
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

    #recovery-screen {
      padding: 24px 32px;
    }

    #recovery-screen h1 {
      font-size: 22px;
      margin: 0 0 8px;
    }

    #recovery-screen .screen-desc {
      font-size: 13px;
      color: #7a707a;
      text-align: center;
      margin-bottom: 16px;
      line-height: 1.5;
    }

    #recovery-screen .form {
      gap: 8px;
    }

    #recovery-screen .input-wrap input {
      padding-top: 10px;
      padding-bottom: 10px;
      font-size: 13px;
    }

    #recovery-screen .field .label-text {
      margin-bottom: 3px;
      font-size: 13px;
    }

    #recovery-screen .btn-primary {
      padding: 11px;
      margin-top: 2px;
    }
  </style>
</head>

<body>
  <main class="page" style="min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <section class="card" id="recovery-screen">

      <h1>Recuperação de Senha</h1>
      <p class="screen-desc">Digite seu e-mail registrado para receber um link de recuperação.</p>

      <?php if ($erro !== ''): ?>
        <p class="msg-erro"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <?php if ($sucesso !== ''): ?>
        <p class="msg-sucesso"><?= htmlspecialchars($sucesso) ?></p>
      <?php endif; ?>

      <form method="POST" action="recuperacao-senha.php" class="form">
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

        <button type="submit" class="btn-primary">RECUPERAR SENHA</button>
      </form>

      <div class="links">
        <p style="text-align:center; margin-top:16px; font-size:14px; color:#5c3b65;">
          <a href="login.php" style="text-decoration:underline; color:#5c3b65;">Voltar ao Login</a>
        </p>
      </div>

    </section>
  </main>
</body>

</html>