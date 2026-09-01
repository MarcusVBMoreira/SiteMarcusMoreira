<?php
/**
 * Bootstrap compartilhado — carregado pelo site público e pelo painel admin.
 *
 *   index.php        →  require __DIR__ . '/inc/bootstrap.php';
 *   admin/*.php      →  require __DIR__ . '/../inc/bootstrap.php';
 *
 * Responsável por: carregar o config.php, definir conexão (db()), tratar
 * erros conforme o ambiente, mandar headers de segurança, sessão endurecida,
 * CSRF e limite de tentativas de login.
 */

// Procura o config.php: primeiro um nível acima do site (produção, fora da
// web); depois na raiz do site (prático no XAMPP local).
$configEncontrado = false;
foreach ([__DIR__ . '/../../config.php', __DIR__ . '/../config.php'] as $caminhoConfig) {
    if (is_file($caminhoConfig)) {
        require_once $caminhoConfig;
        $configEncontrado = true;
        break;
    }
}
if (!$configEncontrado) {
    http_response_code(500);
    exit('Configuração ausente: crie o config.php a partir de deploy/config.example.php.');
}
unset($configEncontrado, $caminhoConfig);

// --- Padrões caso o config.php seja antigo ---------------------------------
if (!defined('APP_ENV'))     define('APP_ENV', 'producao');
if (!defined('FORCE_HTTPS')) define('FORCE_HTTPS', APP_ENV === 'producao');

const APP_DEBUG = (APP_ENV !== 'producao');

// --- Erros -----------------------------------------------------------------
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('display_errors', APP_DEBUG ? '1' : '0');

if (!APP_DEBUG) {
    set_exception_handler(static function (\Throwable $e): void {
        error_log('Erro não tratado: ' . $e);
        http_response_code(500);
        echo 'Ocorreu um erro inesperado. Tente novamente em instantes.';
    });
    register_shutdown_function(static function (): void {
        $erro = error_get_last();
        if ($erro && in_array($erro['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            http_response_code(500);
            echo 'Ocorreu um erro inesperado. Tente novamente em instantes.';
        }
    });
}

date_default_timezone_set('America/Sao_Paulo');
mb_internal_encoding('UTF-8');

// --- HTTPS + headers de segurança (só em requisição web) ------------------
if (PHP_SAPI !== 'cli') {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');

    if (FORCE_HTTPS && !$https && ($_SERVER['HTTP_HOST'] ?? '') !== '') {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
        exit;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-XSS-Protection: 0');
    header(
        "Content-Security-Policy: default-src 'self'; "
        . "img-src 'self' data:; "
        . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
        . "font-src 'self' https://fonts.gstatic.com; "
        . "script-src 'self' 'unsafe-inline'; "
        . "connect-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'"
    );
    if ($https) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// -------------------------------------------------------------------------
// Banco de dados
// -------------------------------------------------------------------------
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Falha ao conectar no banco: ' . $e->getMessage());
            http_response_code(503);
            exit(APP_DEBUG
                ? 'Erro de conexão com o banco: ' . htmlspecialchars($e->getMessage())
                : 'Serviço temporariamente indisponível.');
        }
    }

    return $pdo;
}

// -------------------------------------------------------------------------
// Helpers
// -------------------------------------------------------------------------
function e(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function is_localhost(): bool
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return in_array($ip, ['127.0.0.1', '::1'], true)
        || str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'localhost');
}

// -------------------------------------------------------------------------
// Sessão endurecida
// -------------------------------------------------------------------------
function iniciar_sessao(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $https,
        'samesite' => 'Lax',
    ]);
    session_name('mm_admin');
    session_start();
}

// -------------------------------------------------------------------------
// CSRF
// -------------------------------------------------------------------------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verificar_csrf(): void
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $enviado)) {
        http_response_code(403);
        exit('Sessão expirada ou requisição inválida. Volte, atualize a página e tente de novo.');
    }
}

// -------------------------------------------------------------------------
// Limite de tentativas de login (anti força bruta)
// -------------------------------------------------------------------------
const LOGIN_MAX_TENTATIVAS = 5;
const LOGIN_JANELA_MIN     = 15;

function login_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
}

/** Retorna os segundos que ainda faltam para desbloquear, ou 0 se liberado. */
function login_bloqueado(): int
{
    $janela = (int) LOGIN_JANELA_MIN;
    $stmt = db()->prepare(
        "SELECT COUNT(*) AS falhas, MAX(criado_em) AS ultima
         FROM login_tentativas
         WHERE ip = ? AND sucesso = 0 AND criado_em > (NOW() - INTERVAL $janela MINUTE)"
    );
    $stmt->execute([login_ip()]);
    $row = $stmt->fetch();

    if (!$row || (int) $row['falhas'] < LOGIN_MAX_TENTATIVAS) {
        return 0;
    }
    $restante = strtotime($row['ultima']) + LOGIN_JANELA_MIN * 60 - time();
    return max(0, $restante);
}

function registrar_tentativa_login(bool $sucesso): void
{
    db()->prepare('INSERT INTO login_tentativas (ip, sucesso) VALUES (?, ?)')
        ->execute([login_ip(), $sucesso ? 1 : 0]);

    if ($sucesso) {
        db()->prepare('DELETE FROM login_tentativas WHERE ip = ?')->execute([login_ip()]);
    }
    // limpeza esporádica de registros antigos
    if (random_int(1, 20) === 1) {
        db()->exec('DELETE FROM login_tentativas WHERE criado_em < (NOW() - INTERVAL 1 DAY)');
    }
}
