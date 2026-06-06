<?php
// ============================================================
//  login.php — O Segurança do Prédio
//  Doces Lilás — Confeitaria
// ============================================================

session_start();

// Se o usuário já tem "crachá" (sessão ativa), manda direto para o painel correto
if (!empty($_SESSION['usuario_id'])) {
  $tipo = $_SESSION['usuario_tipo'] ?? 'cliente';
  if ($tipo === 'admin') {
    header('Location: dashboard.php');
  } else {
    header('Location: ../ecommerce/index.html');
  }
  exit;
}

require_once '../../config.php';

$erro = '';

// ── Processamento do formulário (POST) ──────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');
  $senha = $_POST['senha'] ?? '';

  // Validação mínima de entrada
  if ($email === '' || $senha === '') {
    $erro = 'Preencha o e-mail e a senha.';
  } else {

    $pdo = conectar();
    $stmt = $pdo->prepare('SELECT id, nome, senha, tipo FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    // password_verify compara a senha digitada com o hash armazenado
    if ($usuario && password_verify($senha, $usuario['senha'])) {

      // ── Emitir o "crachá" (sessão) ──────────────────
      session_regenerate_id(true);   // proteção contra fixação de sessão
      $_SESSION['usuario_id'] = $usuario['id'];
      $_SESSION['usuario_nome'] = $usuario['nome'];
      $_SESSION['usuario_tipo'] = $usuario['tipo'] ?? 'cliente';

      if ($_SESSION['usuario_tipo'] === 'admin') {
        header('Location: dashboard.php');
      } else {
        header('Location: ../ecommerce/index.html');
      }
      exit;

    } else {
      $erro = 'E-mail ou senha incorretos. Verifique seus dados.';
    }
  }
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Doces Lilás — Login</title>
  <link rel="stylesheet" href="../../css/global.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
  <main class="page">
    <section class="card" id="login-screen">

      <h1>Login</h1>

      <?php if ($erro !== ''): ?>
        <p class="msg-erro"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <form method="POST" action="login.php" class="form">

        <label class="field">
          <span class="label-text">E-mail</span>
          <div class="input-wrap">
            <input type="email" name="email" placeholder="seuemail@gmail.com"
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
            <input type="password" name="senha" placeholder="••••••••" required autocomplete="current-password" />
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path
                  d="M17 8h-1V6c0-2.8-2.2-5-5-5S6 3.2 6 6v2H5c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8c0-1.1-.9-2-2-2zM9 6c0-1.7 1.3-3 3-3s3 1.3 3 3v2H9V6zm3 9.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5z" />
              </svg>
            </span>
          </div>
        </label>

        <button type="submit" class="btn-primary">ENTRAR</button>
      </form>

      <div class="links">
        <a href="cadastro.php">Criar uma conta</a>
        <a href="recuperacao-senha.php">Esqueceu a senha?</a>
      </div>

      <div class="links" style="margin-top:15px; justify-content:center; display:flex">
        <a href="suporte.php" style="opacity:0.8">Precisa de ajuda? Contate o suporte</a>
      </div>

    </section>
  </main>
</body>

</html>