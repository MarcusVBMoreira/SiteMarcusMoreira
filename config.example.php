<?php
// RENOMEIE este arquivo para "config.php" antes de subir para o servidor.
// Ele deve ficar FORA da pasta public_html (na raiz da conta Hostinger),
// assim ninguém consegue acessá-lo pelo navegador.
//
// Só define constantes. A lógica de conexão e segurança fica em
// public_html/inc/bootstrap.php (esse sim é versionado).

// --- Ambiente ---------------------------------------------------------------
// 'producao' no servidor  |  'local' na sua máquina (XAMPP).
// Em 'producao' os erros não aparecem na tela (vão para o log).
define('APP_ENV', 'producao');

// --- Banco de dados MySQL (hPanel > Bancos de Dados) ------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'u000000000_portfolio');
define('DB_USER', 'u000000000_admin');
define('DB_PASS', 'sua_senha_do_banco_aqui');

// --- Login do painel administrativo ---------------------------------------
define('ADMIN_USER', 'marcus');
// Gere o hash com public_html/admin/gerar-senha.php (só funciona em localhost)
// e APAGUE aquele arquivo depois de usar.
define('ADMIN_PASS_HASH', 'COLE_AQUI_O_HASH_GERADO');

// --- Força HTTPS (recomendado em produção; deixe false no XAMPP) -----------
define('FORCE_HTTPS', true);
