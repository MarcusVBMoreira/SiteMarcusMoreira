<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
verificar_csrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    db()->prepare("UPDATE projetos SET ativo = NOT ativo WHERE id = ?")->execute([$id]);
}

header('Location: dashboard.php?ok=1');
exit;
