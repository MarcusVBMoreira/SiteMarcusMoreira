# Portfólio — marcusmoreira.com.br

Site público + painel administrativo simples (PHP 8 + MySQL) para gerenciar os
projetos que aparecem no site.

## Estrutura

```
config.example.php          → modelo do config.php (fica FORA do public_html)
database.sql                → cria as tabelas no MySQL
.htaccess                   → bloqueia acesso web à raiz do projeto
public_html/                → tudo aqui vai para o public_html da Hostinger
  index.php                  → site público
  .htaccess                  → regras da raiz pública
  assets/style.css
  inc/
    bootstrap.php             → conexão, sessão, CSRF, headers, anti força bruta
    .htaccess                 → nega acesso direto
  admin/                     → painel (marcusmoreira.com.br/admin)
    .htaccess                 → noindex
    login.php / logout.php / auth.php
    dashboard.php / formulario.php
    salvar.php / deletar.php / toggle.php
    gerar-senha.php           → só funciona em localhost; apague depois de usar
```

`config.php` **nunca** é versionado (está no `.gitignore`). Ele guarda a senha do
banco e o hash da senha de login.

## Rodando localmente (XAMPP)

1. Suba Apache e MySQL no XAMPP Control Panel.
2. Crie o banco e importe o schema:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE sitemarcusm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   C:\xampp\mysql\bin\mysql.exe -u root sitemarcusm < database.sql
   ```
3. O `config.php` local já vem pronto neste repositório de trabalho apontando
   para o banco `sitemarcusm` (usuário `root`, sem senha). Se precisar recriar,
   copie o `config.example.php` e ajuste `APP_ENV` para `local` e `FORCE_HTTPS`
   para `false`.
4. Acesse:
   - Site: `http://localhost/SiteMarcusMoreira/public_html/`
   - Painel: `http://localhost/SiteMarcusMoreira/public_html/admin/login.php`
     (login de desenvolvimento: **marcus / admin123**)

## Passo a passo na Hostinger (hPanel)

### 1. Criar o banco de dados
1. hPanel → **Bancos de Dados** → **Bancos de Dados MySQL**.
2. Crie um banco (ex: `u000_portfolio`) e um usuário com senha. Anote nome do
   banco, usuário e senha.
3. Abra o **phpMyAdmin** desse banco e importe o `database.sql` (aba "Importar").

### 2. Preparar o config.php
1. Copie `config.example.php` para `config.php`.
2. Deixe `APP_ENV` como `'producao'` e `FORCE_HTTPS` como `true`.
3. Preencha `DB_HOST` (geralmente `localhost`), `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Defina `ADMIN_USER`. O `ADMIN_PASS_HASH` você gera no passo 4.

### 3. Enviar os arquivos (Gerenciador de Arquivos ou FTP)

```
/home/SEU_USUARIO/
  config.php                    ← aqui, FORA do public_html
/home/SEU_USUARIO/public_html/
  index.php
  .htaccess
  assets/
  inc/
  admin/
```

O conteúdo da pasta `public_html/` deste projeto vai **dentro** do `public_html`
da Hostinger. O `config.php` vai **um nível acima**, na raiz da conta — assim
nunca fica acessível pelo navegador.

### 4. Gerar a senha de login

Preferencial, pelo terminal SSH da Hostinger (ou no seu PC com PHP):

```
php -r "echo password_hash('SUA_SENHA_AQUI', PASSWORD_DEFAULT), PHP_EOL;"
```

Copie o hash para `ADMIN_PASS_HASH` no `config.php`.

Sem SSH: rode `gerar-senha.php` **na sua máquina** (`http://localhost/.../admin/gerar-senha.php`)
— ele só responde em localhost. Depois **apague o `gerar-senha.php`** antes de
subir, ou não o envie.

### 5. Testar
- Site: `https://marcusmoreira.com.br`
- Painel: `https://marcusmoreira.com.br/admin/login.php`

## Como cadastrar um novo projeto
1. Suba o site do projeto no subdomínio correspondente, como você já faz.
2. Entre no painel (`/admin`) → **+ novo projeto**.
3. Preencha subdomínio, link, tipo, ano, descrição curta, propósito e as
   tecnologias. Marque "Visível no site público" e salve.
4. O projeto aparece automaticamente na página principal.

Para tirar um projeto do ar sem apagá-lo, use o botão **ativo/inativo** na lista.

## Segurança

- Senha do painel guardada como hash (`password_hash`), nunca em texto puro.
- `config.php` fora da pasta pública e fora do Git.
- Proteção CSRF em todos os formulários do painel.
- Limite de 5 tentativas de login por IP a cada 15 minutos.
- Sessão com cookie `HttpOnly` + `SameSite=Lax` (+ `Secure` sob HTTPS).
- Headers de segurança (CSP, X-Frame-Options, nosniff, HSTS sob HTTPS).
- Em `APP_ENV = producao` os erros vão para o log, não para a tela.
- `FORCE_HTTPS = true` redireciona http → https automaticamente.
- Ative o SSL grátis da Hostinger no domínio principal e em cada subdomínio.
