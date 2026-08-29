<?php
require_once __DIR__ . '/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$p = [
    'id' => '', 'subdominio' => '', 'tipo' => '', 'status' => 'build', 'ativo' => 1,
    'ano' => date('Y'), 'descricao' => '', 'proposito' => '', 'stack' => '', 'url' => '', 'ordem' => 0,
];

if ($id) {
    $stmt = db()->prepare("SELECT * FROM projetos WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $p = $found;
    } else {
        header('Location: dashboard.php');
        exit;
    }
}

// Reexibe os dados e o erro caso salvar.php tenha recusado a validação.
$erro = $_SESSION['form_erro'] ?? '';
if (!empty($_SESSION['form_dados'])) {
    $p = array_merge($p, $_SESSION['form_dados']);
    $p['id'] = $id ?: '';
}
unset($_SESSION['form_erro'], $_SESSION['form_dados']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= $id ? 'Editar' : 'Novo' ?> projeto</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body>
  <div class="topbar">
    <div class="wrap">
      <span class="brand mono">$ admin@marcusmoreira.com.br</span>
      <nav>
        <a href="dashboard.php">← voltar</a>
        <form method="post" action="logout.php"><?= campo_csrf() ?><button type="submit">sair</button></form>
      </nav>
    </div>
  </div>

  <div class="wrap">
    <h1><?= $id ? 'Editar projeto' : 'Novo projeto' ?></h1>

    <?php if ($erro): ?><div class="alert error"><?= e($erro) ?></div><?php endif; ?>

    <div class="card">
      <form method="post" action="salvar.php">
        <?= campo_csrf() ?>
        <input type="hidden" name="id" value="<?= e($p['id']) ?>">

        <label for="subdominio">Subdomínio</label>
        <input type="text" id="subdominio" name="subdominio" value="<?= e($p['subdominio']) ?>" placeholder="loja" pattern="[a-z0-9-]+" required>
        <div class="hint">Só o nome, sem ".marcusmoreira.com.br" — letras minúsculas, números e hífen. Ex: "loja", "blog", "financas"</div>

        <label for="url">Link completo do site</label>
        <input type="url" id="url" name="url" value="<?= e($p['url']) ?>" placeholder="https://loja.marcusmoreira.com.br" required>

        <label for="tipo">Tipo</label>
        <input type="text" id="tipo" name="tipo" value="<?= e($p['tipo']) ?>" placeholder="e-commerce, blog, saas, ferramenta..." maxlength="60" required>

        <label for="ano">Ano de criação</label>
        <input type="number" id="ano" name="ano" value="<?= e($p['ano']) ?>" min="2015" max="<?= (int) date('Y') + 1 ?>" required>

        <label for="status">Status do projeto</label>
        <select id="status" name="status">
          <option value="online" <?= $p['status'] === 'online' ? 'selected' : '' ?>>Online</option>
          <option value="build" <?= $p['status'] === 'build' ? 'selected' : '' ?>>Em build</option>
        </select>

        <label for="descricao">Descrição curta (aparece na listagem)</label>
        <input type="text" id="descricao" name="descricao" value="<?= e($p['descricao']) ?>" maxlength="255" required>

        <label for="proposito">Propósito do site (aparece nos detalhes)</label>
        <textarea id="proposito" name="proposito" required><?= e($p['proposito']) ?></textarea>

        <label for="stack">Tecnologias usadas</label>
        <input type="text" id="stack" name="stack" value="<?= e($p['stack']) ?>" placeholder="Next.js, Node.js, PostgreSQL" maxlength="255" required>
        <div class="hint">Separe por vírgula</div>

        <label for="ordem">Ordem de exibição</label>
        <input type="number" id="ordem" name="ordem" value="<?= e($p['ordem']) ?>">
        <div class="hint">Números menores aparecem primeiro na lista</div>

        <label style="display:flex; align-items:center; gap:8px; margin-top:20px;">
          <input type="checkbox" name="ativo" value="1" style="width:auto;" <?= $p['ativo'] ? 'checked' : '' ?>>
          <span style="font-family:var(--sans); color:var(--ink); text-transform:none; letter-spacing:0;">Visível no site público</span>
        </label>

        <div class="form-actions">
          <button type="submit" class="btn primary">Salvar</button>
          <a href="dashboard.php" class="btn ghost">cancelar</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
