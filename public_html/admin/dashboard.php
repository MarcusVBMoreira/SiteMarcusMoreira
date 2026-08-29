<?php
require_once __DIR__ . '/auth.php';

$projetos = db()->query("SELECT * FROM projetos ORDER BY ordem ASC, criado_em DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Painel — Projetos</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="topbar">
    <div class="wrap">
      <span class="brand mono">$ admin@marcusmoreira.com.br</span>
      <nav>
        <a href="../index.php" target="_blank" rel="noopener">ver site</a>
        <form method="post" action="logout.php"><?= campo_csrf() ?><button type="submit">sair</button></form>
      </nav>
    </div>
  </div>

  <div class="wrap">
    <h1>Projetos</h1>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert success">Alterações salvas.</div>
    <?php endif; ?>

    <div class="card">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <span class="mono" style="font-size:13px; color:var(--ink-dim);"><?= count($projetos) ?> projeto(s) cadastrado(s)</span>
        <a href="formulario.php" class="btn primary">+ novo projeto</a>
      </div>

      <?php if (count($projetos) === 0): ?>
        <p style="color:var(--ink-dim); font-family:var(--mono); font-size:13px;">Nenhum projeto cadastrado ainda.</p>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Subdomínio</th><th>Tipo</th><th>Status</th><th>Visível no site</th><th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projetos as $p): ?>
          <tr>
            <td class="mono"><?= e($p['subdominio']) ?>.marcusmoreira.com.br</td>
            <td><?= e($p['tipo']) ?></td>
            <td>
              <span class="pill <?= $p['status'] === 'online' ? 'ativo' : 'inativo' ?>">
                <span class="d"></span><?= $p['status'] === 'online' ? 'online' : 'em build' ?>
              </span>
            </td>
            <td>
              <form method="post" action="toggle.php">
                <?= campo_csrf() ?>
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <button type="submit" class="pill <?= $p['ativo'] ? 'ativo' : 'inativo' ?>" style="border:1px solid; cursor:pointer;">
                  <span class="d"></span><?= $p['ativo'] ? 'ativo' : 'inativo' ?>
                </button>
              </form>
            </td>
            <td>
              <div class="actions">
                <a href="formulario.php?id=<?= (int) $p['id'] ?>">editar</a>
                <form method="post" action="deletar.php" onsubmit="return confirm('Excluir este projeto definitivamente?');">
                  <?= campo_csrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                  <button type="submit" class="del">excluir</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
