<?php
// ============================================================
//  suporte.php — Suporte ao Usuário
//  Doces Lilás — Confeitaria
// ============================================================

session_start();
require_once '../config.php';

$erro = '';
$sucesso = '';

// Pré-preenche com dados do usuário logado, se houver
$nomeLogado = $_SESSION['usuario_nome'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $assunto = trim($_POST['assunto'] ?? '');
  $mensagem = trim($_POST['mensagem'] ?? '');

  if ($nome === '' || $email === '' || $assunto === '' || $mensagem === '') {
    $erro = 'Preencha todos os campos antes de enviar.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = 'Informe um e-mail válido.';
  } else {
    /*
     * ── Aqui você integraria o envio real de e-mail ──────────────────
     * Exemplo com PHPMailer (via Composer):
     *
     * $mail = new PHPMailer\PHPMailer\PHPMailer();
     * $mail->setFrom($email, $nome);
     * $mail->addAddress('suporte@doceslilas.com.br');
     * $mail->Subject = $assunto;
     * $mail->Body    = $mensagem;
     * $mail->send();
     * ─────────────────────────────────────────────────────────────────
     */
    $sucesso = "Mensagem enviada, {$nome}! Entraremos em contato em breve.";
  }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doces Lilás — Suporte ao Usuário</title>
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

    #support-screen {
      padding: 24px 32px;
    }

    #support-screen h1 {
      font-size: 22px;
      margin: 0 0 8px;
    }

    #support-screen .screen-desc {
      font-size: 13px;
      color: #7a707a;
      text-align: center;
      margin-bottom: 16px;
      line-height: 1.5;
    }

    #support-screen .form {
      gap: 8px;
    }

    #support-screen .input-wrap input,
    #support-screen .input-wrap textarea {
      padding-top: 10px;
      padding-bottom: 10px;
      font-size: 13px;
    }

    #support-screen .field .label-text {
      margin-bottom: 3px;
      font-size: 13px;
    }

    #support-screen .btn-primary {
      padding: 11px;
      margin-top: 2px;
    }

    #support-screen .input-wrap {
      position: relative;
    }

    #support-screen textarea {
      width: 100%;
      padding: 10px 46px 10px 16px;
      border-radius: 16px;
      border: 1px solid #e6dff0;
      background: #eadff6;
      outline: none;
      font-size: 13px;
      font-family: "Poppins", sans-serif;
      resize: none;
      height: 90px;
      line-height: 1.5;
    }

    #support-screen textarea:focus {
      box-shadow: 0 0 0 4px rgba(139, 95, 191, 0.12);
      border-color: #8b5fbf;
    }

    #support-screen .icon-top {
      position: absolute;
      right: 14px;
      top: 12px;
      width: 18px;
      height: 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      opacity: 0.9;
    }

    #support-screen .icon-top svg {
      width: 18px;
      height: 18px;
      fill: #5c3b65;
    }
  </style>
</head>

<body>
  <main class="page" style="min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <section class="card" id="support-screen">

      <h1>Suporte ao Usuário</h1>
      <p class="screen-desc">Descreva seu problema ou dúvida e entraremos em contato em breve.</p>

      <?php if ($erro !== ''): ?>
        <p class="msg-erro"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <?php if ($sucesso !== ''): ?>
        <p class="msg-sucesso"><?= htmlspecialchars($sucesso) ?></p>
      <?php endif; ?>

      <form method="POST" action="suporte.php" class="form">

        <label class="field">
          <span class="label-text">Nome</span>
          <div class="input-wrap">
            <input type="text" name="nome" placeholder="Digite seu nome"
              value="<?= htmlspecialchars($_POST['nome'] ?? $nomeLogado) ?>" required />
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
          <span class="label-text">Assunto</span>
          <div class="input-wrap">
            <input type="text" name="assunto" placeholder="Digite o assunto"
              value="<?= htmlspecialchars($_POST['assunto'] ?? '') ?>" required />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z" />
              </svg>
            </span>
          </div>
        </label>

        <label class="field">
          <span class="label-text">Mensagem</span>
          <div class="input-wrap">
            <textarea name="mensagem" placeholder="Descreva sua dúvida ou problema..."
              required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
            <span class="icon-top" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zm17.71-10.21a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
              </svg>
            </span>
          </div>
        </label>

        <button type="submit" class="btn-primary">ENVIAR MENSAGEM</button>
      </form>

      <div class="links">
        <p style="text-align:center; margin-top:8px; font-size:14px; color:#5c3b65;">
          <a href="login.php" style="text-decoration:underline; color:#5c3b65;">Voltar ao Login</a>
        </p>
      </div>

    </section>
  </main>
</body>

</html>