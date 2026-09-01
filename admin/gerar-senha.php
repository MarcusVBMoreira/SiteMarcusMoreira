<?php
// FERRAMENTA DE USO ÚNICO. Gera o hash da senha de login para colar em
// config.php (ADMIN_PASS_HASH). Só funciona em localhost — no servidor
// prefira o comando de linha do README. Apague este arquivo depois de usar.

require_once __DIR__ . '/../inc/bootstrap.php';

if (!is_localhost()) {
    http_response_code(404);
    exit('Não encontrado.');
}

$hash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['senha'])) {
    $hash = password_hash((string) $_POST['senha'], PASSWORD_DEFAULT);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="robots" content="noindex, nofollow">
<title>Gerar hash de senha</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <h1 class="mono">$ gerar-hash</h1>
      <form method="post">
        <label for="senha">Senha desejada para o login</label>
        <input type="text" id="senha" name="senha" required>
        <div class="form-actions">
          <button type="submit" class="btn primary">Gerar hash</button>
        </div>
      </form>
      <?php if ($hash): ?>
        <label>Hash gerado (cole em config.php)</label>
        <textarea readonly onclick="this.select()"><?= e($hash) ?></textarea>
      <?php endif; ?>
      <p class="alert error" style="margin-top:20px;">⚠️ Apague este arquivo (gerar-senha.php) do servidor assim que copiar o hash.</p>
    </div>
  </div>
</body>
</html>
