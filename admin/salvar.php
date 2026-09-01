<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
verificar_csrf();

$id = (int) ($_POST['id'] ?? 0);

$subdominio = strtolower(trim($_POST['subdominio'] ?? ''));
$url        = trim($_POST['url'] ?? '');
$tipo       = trim($_POST['tipo'] ?? '');
$ano        = (int) ($_POST['ano'] ?? 0);
$status     = ($_POST['status'] ?? '') === 'online' ? 'online' : 'build';
$descricao  = trim($_POST['descricao'] ?? '');
$proposito  = trim($_POST['proposito'] ?? '');
$stack      = trim($_POST['stack'] ?? '');
$ordem      = (int) ($_POST['ordem'] ?? 0);
$ativo      = isset($_POST['ativo']) ? 1 : 0;

$erros = [];
if (!preg_match('/^[a-z0-9-]{1,60}$/', $subdominio)) {
    $erros[] = 'Subdomínio inválido (só letras minúsculas, números e hífen).';
}
if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url) || mb_strlen($url) > 255) {
    $erros[] = 'O link do site precisa ser uma URL http(s) válida.';
}
if ($tipo === '' || mb_strlen($tipo) > 60) {
    $erros[] = 'Informe o tipo (até 60 caracteres).';
}
if ($ano < 2015 || $ano > (int) date('Y') + 1) {
    $erros[] = 'Ano fora do intervalo permitido.';
}
if ($descricao === '' || mb_strlen($descricao) > 255) {
    $erros[] = 'A descrição curta é obrigatória (até 255 caracteres).';
}
if ($proposito === '') {
    $erros[] = 'O propósito é obrigatório.';
}
if ($stack === '' || mb_strlen($stack) > 255) {
    $erros[] = 'Informe as tecnologias (até 255 caracteres).';
}

if ($erros) {
    $_SESSION['form_erro']  = implode(' ', $erros);
    $_SESSION['form_dados'] = $_POST;
    header('Location: ' . ($id ? "formulario.php?id=$id" : 'formulario.php'));
    exit;
}

$dados = compact('subdominio', 'url', 'tipo', 'ano', 'status', 'descricao', 'proposito', 'stack', 'ordem', 'ativo');

if ($id) {
    $dados['id'] = $id;
    $sql = "UPDATE projetos SET subdominio=:subdominio, url=:url, tipo=:tipo, ano=:ano, status=:status,
            descricao=:descricao, proposito=:proposito, stack=:stack, ordem=:ordem, ativo=:ativo
            WHERE id=:id";
} else {
    $sql = "INSERT INTO projetos (subdominio, url, tipo, ano, status, descricao, proposito, stack, ordem, ativo)
            VALUES (:subdominio, :url, :tipo, :ano, :status, :descricao, :proposito, :stack, :ordem, :ativo)";
}

db()->prepare($sql)->execute($dados);

header('Location: dashboard.php?ok=1');
exit;
