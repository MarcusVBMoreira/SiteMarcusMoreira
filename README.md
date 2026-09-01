# Portfólio — marcusmoreira.com.br

Site público + painel administrativo (PHP 8 + MySQL) para gerenciar os projetos
que aparecem no site.

## Estrutura

O conteúdo do repositório **é** o conteúdo do `public_html`:

```
index.php                → site público
.htaccess                → regras do site (bloqueia .git, config.php, dumps...)
assets/  style.css  foto.jpeg
inc/
  bootstrap.php           → conexão, sessão, CSRF, headers, anti força bruta
  .htaccess               → nega acesso direto
admin/                   → painel  (marcusmoreira.com.br/admin)
  .htaccess               → noindex
  login.php  logout.php  auth.php
  dashboard.php  formulario.php
  salvar.php  deletar.php  toggle.php
  gerar-senha.php          → só funciona em localhost; apague depois de usar
deploy/                  → NÃO é servido pela web
  config.example.php       → modelo do config.php
  database.sql             → cria as tabelas
```

O `bootstrap.php` procura o `config.php` em dois lugares, nesta ordem:

1. **um nível acima** da raiz do site — usado em produção (fica fora da web);
2. **na raiz** do site — prático no XAMPP local.

O `config.php` nunca é versionado (`.gitignore`), porque guarda a senha do banco
e o hash da senha de login.

## Rodando localmente (XAMPP)

1. Suba Apache e MySQL no XAMPP Control Panel.
2. Crie o banco e importe o schema:
   ```
   C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE sitemarcusm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   C:\xampp\mysql\bin\mysql.exe -u root sitemarcusm < deploy/database.sql
   ```
3. O `config.php` local já vem neste diretório de trabalho, apontando para o
   banco `sitemarcusm` (`root`, sem senha) com `APP_ENV = local`.
4. Acesse:
   - Site: `http://localhost/SiteMarcusMoreira/`
   - Painel: `http://localhost/SiteMarcusMoreira/admin/login.php`
     (login de desenvolvimento: **MarcusMoreira / @Mariana01**)

## Deploy na Hostinger (Git automático)

### 1. Banco de dados
1. hPanel → **Bancos de Dados → Bancos de Dados MySQL**. Crie um banco e um
   usuário; anote nome do banco, usuário e senha.
2. **phpMyAdmin** desse banco → aba **Importar** → envie o `deploy/database.sql`.

### 2. Conectar o repositório
1. hPanel → **Avançado → GIT**.
2. Repositório: a URL do seu GitHub. Branch: `main`. Diretório: **`public_html`**.
3. Salve. A partir daí, cada `git push` no GitHub pode ser publicado pelo botão
   **Deploy** (ou por webhook automático, se você configurar).

Isso coloca `index.php`, `assets/`, `admin/`, `inc/` direto na raiz do site —
sem pasta aninhada.

### 3. Criar o config.php (uma única vez)
No **Gerenciador de Arquivos**, suba um nível **acima** do `public_html`
(a raiz da conta, algo como `/home/uXXXXXX/`) e crie ali o `config.php`,
usando o `deploy/config.example.php` como base:

```php
<?php
define('APP_ENV', 'producao');
define('FORCE_HTTPS', true);

define('DB_HOST', 'localhost');
define('DB_NAME', 'uXXXXXX_portfolio');
define('DB_USER', 'uXXXXXX_admin');
define('DB_PASS', 'a_senha_do_banco');

define('ADMIN_USER', 'MarcusMoreira');
define('ADMIN_PASS_HASH', 'COLE_O_HASH_AQUI');
```

Estrutura final no servidor:

```
/home/uXXXXXX/
  config.php              ← aqui, FORA do public_html
  public_html/            ← o repositório é publicado aqui
    index.php  .htaccess  assets/  admin/  inc/  deploy/  ...
```

Como `config.php` está fora do `public_html` e fora do Git, ele **sobrevive**
a todos os deploys e nunca fica acessível pelo navegador.

### 4. Gerar a senha do painel
No seu PC (ou no SSH da Hostinger):

```
php -r "echo password_hash('SUA_SENHA', PASSWORD_DEFAULT), PHP_EOL;"
```

Cole o resultado em `ADMIN_PASS_HASH` no `config.php`.
(O `admin/gerar-senha.php` também gera, mas só responde em `localhost`.)

### 5. Testar
- Site: `https://marcusmoreira.com.br`
- Painel: `https://marcusmoreira.com.br/admin/login.php`

## Como cadastrar um novo projeto
Painel (`/admin`) → **+ novo projeto**. Preencha subdomínio, link, tipo, ano,
descrição, propósito e tecnologias. Marque “Visível no site público” e salve —
o projeto aparece na home automaticamente. O botão **ativo/inativo** esconde
sem apagar.

## Segurança
- Senha do painel como hash (`password_hash`), nunca em texto puro.
- `config.php` fora da web e fora do Git.
- CSRF em todos os formulários do painel; limite de 5 logins por IP / 15 min.
- Sessão com cookie `HttpOnly` + `SameSite=Lax` (+ `Secure` sob HTTPS).
- Headers de segurança (CSP, X-Frame-Options, nosniff) e HSTS sob HTTPS.
- `.htaccess` bloqueia `.git/`, `config.php`, `*.sql`, `*.md`.
- Em `APP_ENV = producao` os erros vão para o log, não para a tela; `FORCE_HTTPS`
  redireciona http → https.
