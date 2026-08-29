-- Estrutura do banco de dados do portfólio — marcusmoreira.com.br
-- Importe no phpMyAdmin (hPanel > Bancos de Dados > phpMyAdmin > Importar)
-- ou localmente:  C:\xampp\mysql\bin\mysql.exe -u root NOME_DO_BANCO < database.sql

CREATE TABLE IF NOT EXISTS projetos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subdominio VARCHAR(60) NOT NULL,          -- ex: loja  (vira loja.marcusmoreira.com.br)
  tipo VARCHAR(60) NOT NULL,                -- ex: e-commerce, blog, saas...
  status ENUM('online','build') NOT NULL DEFAULT 'build',
  ativo TINYINT(1) NOT NULL DEFAULT 1,      -- 1 = aparece no site, 0 = escondido
  ano YEAR NOT NULL,
  descricao VARCHAR(255) NOT NULL,          -- descrição curta (aparece na listagem)
  proposito TEXT NOT NULL,                  -- descrição longa (aparece no modal)
  stack VARCHAR(255) NOT NULL,              -- tecnologias separadas por vírgula
  url VARCHAR(255) NOT NULL,                -- link completo (https://loja.marcusmoreira.com.br)
  ordem INT NOT NULL DEFAULT 0,             -- ordem de exibição (menor aparece primeiro)
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_publico (ativo, ordem, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Registro de tentativas de login do painel (limite anti força bruta).
CREATE TABLE IF NOT EXISTS login_tentativas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  sucesso TINYINT(1) NOT NULL DEFAULT 0,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_data (ip, criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Projetos do portfólio.
-- status: 'online' = subdomínio no ar | 'build' = em construção.
-- Ajuste online/build e a visibilidade de cada um pelo painel (/admin).
INSERT INTO projetos (subdominio, tipo, status, ativo, ano, descricao, proposito, stack, url, ordem) VALUES
('psiagenda', 'sistema web', 'online', 1, 2026,
  'Agendamento e acompanhamento de consultas para psicólogos.',
  'Sistema de agendamento de consultas para psicólogos, com acompanhamento das sessões, visualização simples da agenda de consultas e geração de relatórios e documentos de forma fácil.',
  'HTML, CSS, JavaScript, PHP, Python',
  'https://psiagenda.marcusmoreira.com.br', 1),

('halloweenmarimarcus', 'sistema para evento', 'online', 1, 2026,
  'Cadastro de jogos e placar para uma noite de jogos.',
  'Sistema simples de cadastro de jogos e pontuação para uma noite de jogos, com votação de melhor fantasia e placar atualizado durante o evento.',
  'HTML, CSS, JavaScript, PHP',
  'https://halloweenmarimarcus.marcusmoreira.com.br', 2),

('hearmeout', 'e-learning', 'online', 1, 2024,
  'Plataforma de curso de Libras com IA para detecção de sinais. Projeto de TCC na ETEC.',
  'Site com o objetivo de vender um curso para aprender Libras, com uso de IA para detectar os sinais de Libras ensinados nas aulas. Projeto de TCC na ETEC.',
  'HTML, CSS, JavaScript, PHP, Python',
  'https://hearmeout.marcusmoreira.com.br', 3),

('salesmeeting2024', 'site de evento', 'online', 1, 2024,
  'Canal oficial de comunicação de um evento corporativo da Baxter.',
  'Site de uso único e exclusivo para um evento da empresa Baxter. Servia como canal oficial de comunicação sobre os detalhes do evento.',
  'HTML, CSS, JavaScript, PHP',
  'https://salesmeeting2024.marcusmoreira.com.br', 4),

('pedroxavier', 'landing page', 'online', 1, 2024,
  'Landing page do oftalmologista Dr. Pedro Xavier.',
  'Transmitir informações sobre o profissional, divulgar seu trabalho e reunir dados de contato e locais de atendimento.',
  'HTML, CSS, JavaScript, PHP',
  'https://pedroxavier.marcusmoreira.com.br', 5),

('romaiap', 'landing page', 'online', 1, 2023,
  'Landing page institucional da empresa Romaiap.',
  'Apresentar a empresa Romaiap e as principais informações da sua fundadora: história, objetivos, valores, conhecimentos e experiências.',
  'HTML, CSS, JavaScript, PHP',
  'https://romaiap.marcusmoreira.com.br', 6);
