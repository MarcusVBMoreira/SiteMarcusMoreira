<?php
// COPIE este arquivo como "config.php".
//   - Produção (Hostinger): um nível ACIMA do public_html (raiz da conta).
//   - Local (XAMPP): na raiz do projeto.
// O bootstrap.php procura nos dois lugares. Veja o README.
//
// Só define constantes. A lógica de conexão e segurança fica em
// inc/bootstrap.php (esse sim é versionado).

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
define('ADMIN_USER', 'MarcusMoreira');
// Gere o hash com:  php -r "echo password_hash('SUA_SENHA', PASSWORD_DEFAULT);"
define('ADMIN_PASS_HASH', 'COLE_AQUI_O_HASH_GERADO');

// --- Força HTTPS (recomendado em produção; deixe false no XAMPP) -----------
define('FORCE_HTTPS', true);
