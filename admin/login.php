<?php
require_once __DIR__ . '/../inc/bootstrap.php';
iniciar_sessao();

if (!empty($_SESSION['admin_logado'])) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';
$espera = login_bloqueado();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();

    if ($espera > 0) {
        $erro = 'Muitas tentativas de login. Aguarde ' . (int) ceil($espera / 60) . ' min e tente novamente.';
    } else {
        $usuario = trim($_POST['usuario'] ?? '');
        $senha   = (string) ($_POST['senha'] ?? '');

        $ok = hash_equals(ADMIN_USER, $usuario) && password_verify($senha, ADMIN_PASS_HASH);
        registrar_tentativa_login($ok);

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['admin_logado'] = true;
            header('Location: dashboard.php');
            exit;
        }

        $erro   = 'Usuário ou senha incorretos.';
        $espera = login_bloqueado();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Login — Painel</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <h1 class="mono">$ login --admin</h1>
      <?php if ($erro): ?><div class="alert error"><?= e($erro) ?></div><?php endif; ?>
      <form method="post">
        <?= campo_csrf() ?>
        <label for="usuario">usuário</label>
        <input type="text" id="usuario" name="usuario" autofocus required autocomplete="username">
        <label for="senha">senha</label>
        <input type="password" id="senha" name="senha" required autocomplete="current-password">
        <div class="form-actions">
          <button type="submit" class="btn primary" <?= $espera > 0 ? 'disabled' : '' ?>>Entrar</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
