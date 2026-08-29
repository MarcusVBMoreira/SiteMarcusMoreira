<?php
require_once __DIR__ . '/../inc/bootstrap.php';
iniciar_sessao();

if (empty($_SESSION['admin_logado'])) {
    header('Location: login.php');
    exit;
}
