<?php
require_once __DIR__ . '/inc/bootstrap.php';

$projetos = db()
    ->query("SELECT * FROM projetos WHERE ativo = 1 ORDER BY ordem ASC, criado_em DESC")
    ->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marcus Moreira — marcusmoreira.com.br</title>
<link rel="stylesheet" href="assets/style.css?v=<?= @filemtime(__DIR__ . '/assets/style.css') ?: '1' ?>">
</head>
<body>

  <div class="topbar">
    <div class="wrap">
      <div class="prompt"><span class="dot"></span> marcusmoreira.com.br</div>
      <nav>
        <a href="#sobre">sobre</a>
        <a href="#projetos">projetos</a>
        <a href="#contato">contato</a>
      </nav>
    </div>
  </div>

  <section class="hero">
    <div class="wrap">
      <div class="hero-eyebrow">
        <span class="tag">A record</span>
        <span>root@marcusmoreira.com.br resolvido</span>
      </div>
      <h1>Marcus Moreira<br><span class="glyph">//</span> dev de software<span class="cursor"></span></h1>
      <p class="sub">Construo produtos web do banco de dados à interface. Este domínio é o diretório raiz — cada projeto abaixo vive no próprio subdomínio, no ar, para você visitar de verdade.</p>
      <div class="hero-actions">
        <a class="btn primary" href="#projetos">ver projetos →</a>
        <a class="btn ghost" href="#contato">falar comigo</a>
      </div>
    </div>
  </section>

  <section class="section" id="sobre">
    <div class="wrap">
      <div class="section-label">sobre</div>
      <div class="about-grid">
        <div>
          <p>Sou desenvolvedor full stack, com <strong>foco em produtos que precisam sair do papel e entrar no ar</strong>. Gosto de projetos pequenos e reais mais do que protótipos que nunca são publicados — por isso cada trabalho aqui tem seu próprio endereço.</p>
          <p>Trabalho da concepção ao deploy: modelagem de dados, back-end, front-end e a infraestrutura que mantém tudo isso respondendo.</p>
          <div class="stack">
            <span>PHP</span><span>JavaScript</span><span>XAMPP</span><span>MySQL</span><span>HTML</span><span>CSS</span><span>Python</span>
          </div>
        </div>
        <div>
          <div class="avatar-box">
            <div class="avatar">
              <img src="assets/foto.jpeg" alt="Marcus Moreira" onerror="this.closest('.avatar').textContent='MM'">
            </div>
            <div class="avatar-name">Marcus Moreira</div>
            <div class="avatar-role">Desenvolvedor de software</div>
          </div>
          <div class="edu-records">
            <div class="edu-record"><span class="etype">EDU</span><span class="eval"><strong>Técnico em Informática para Internet</strong> — Etec Maria Cristina Medeiros · concluído em 2025</span></div>
            <div class="edu-record"><span class="etype">EDU</span><span class="eval"><strong>Engenharia de Software</strong> — Fundação Santo André · conclusão prevista para 2029</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="projetos">
    <div class="wrap">
      <div class="section-label">projetos · zona de domínio</div>

      <?php if (count($projetos) > 0): ?>
        <div class="zone-head">
          <div>subdomínio</div><div>tipo</div><div>status</div><div>descrição</div><div></div>
        </div>
        <div id="zone-list"></div>
      <?php else: ?>
        <div class="empty-state">Nenhum projeto publicado no momento. Volte em breve.</div>
      <?php endif; ?>

    </div>
  </section>

  <section class="section" id="contato" style="border-bottom:none;">
    <div class="wrap">
      <div class="section-label">contato · registros</div>
      <div class="records">
        <div class="record"><span class="rtype">MX</span><span class="rname">email</span><a class="rval" href="mailto:contato@marcusmoreira.com.br">contato@marcusmoreira.com.br</a></div>
        <div class="record"><span class="rtype">MX</span><span class="rname">email alt</span><a class="rval" href="mailto:marcus.moreira@gmail.com">marcus.moreira@gmail.com</a></div>
        <div class="record"><span class="rtype">TXT</span><span class="rname">github</span><a class="rval" href="https://github.com/MarcusVBMoreira" target="_blank" rel="noopener noreferrer">github.com/MarcusVBMoreira</a></div>
        <div class="record"><span class="rtype">TXT</span><span class="rname">linkedin</span><a class="rval" href="https://www.linkedin.com/in/marcusvbmoreira/" target="_blank" rel="noopener noreferrer">linkedin.com/in/marcusvbmoreira</a></div>
        <div class="record"><span class="rtype">TTL</span><span class="rname">resposta</span><span class="rval">geralmente em até 24h</span></div>
      </div>
    </div>
  </section>

  <footer>
    <div class="wrap">
      <span>© <?= date('Y') ?> Marcus Moreira</span>
      <span>zona servida a partir de marcusmoreira.com.br</span>
    </div>
  </footer>

  <div class="modal-backdrop" id="modalBackdrop">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="modal-bar">
        <span><span class="cmd">$</span> whois <span id="modalCmdDomain"></span></span>
        <button class="close-btn" id="modalClose" aria-label="Fechar">✕</button>
      </div>
      <div class="modal-body">
        <div class="modal-title" id="modalTitle"></div>
        <div class="modal-status" id="modalStatus"></div>
        <dl class="who-grid">
          <dt>propósito</dt><dd id="modalPurpose"></dd>
          <dt>ano</dt><dd id="modalYear"></dd>
          <dt>tipo</dt><dd id="modalType"></dd>
          <dt>stack</dt><dd class="who-tags" id="modalStack"></dd>
        </dl>
        <div class="modal-actions">
          <a class="btn primary" id="modalVisit" href="#" target="_blank" rel="noopener noreferrer">visitar site ↗</a>
          <button class="btn ghost" id="modalCloseBtn">fechar</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Dados vindos do banco (gerados pelo PHP). As flags JSON_HEX_* impedem
    // que tags ou aspas no conteúdo quebrem ou escapem desta tag script.
    const projects = <?= json_encode(array_map(function ($p) {
      return [
        'sub'     => $p['subdominio'],
        'type'    => $p['tipo'],
        'status'  => $p['status'] === 'online' ? 'online' : 'build',
        'year'    => (string) $p['ano'],
        'desc'    => $p['descricao'],
        'purpose' => $p['proposito'],
        'stack'   => array_values(array_filter(array_map('trim', explode(',', $p['stack'])))),
        'url'     => $p['url'],
      ];
    }, $projetos), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    // Só deixa passar links http(s) — bloqueia javascript:, data: etc.
    function linkSeguro(url) {
      try {
        const u = new URL(url, window.location.origin);
        return (u.protocol === 'http:' || u.protocol === 'https:') ? u.href : '#';
      } catch (_) {
        return '#';
      }
    }

    function el(tag, className, text) {
      const node = document.createElement(tag);
      if (className) node.className = className;
      if (text != null) node.textContent = text;
      return node;
    }

    const list = document.getElementById('zone-list');
    if (list) {
      projects.forEach((p) => {
        const row = el('button', 'zone-row');
        row.type = 'button';

        const domain = el('div', 'z-domain');
        domain.append(el('span', 'root', p.sub), el('span', 'sub', '.marcusmoreira.com.br'));

        const status = el('div', 'z-status ' + p.status);
        status.append(el('span', 'd'), document.createTextNode(p.status === 'online' ? 'online' : 'em build'));

        const actions = el('div', 'z-actions');
        const visit = el('a', 'z-visit', 'visitar ↗');
        visit.href = linkSeguro(p.url);
        visit.target = '_blank';
        visit.rel = 'noopener noreferrer';
        visit.addEventListener('click', (ev) => ev.stopPropagation());
        actions.append(el('span', 'z-detail', 'detalhes'), visit);

        row.append(domain, el('div', 'z-type', p.type), status, el('div', 'z-desc', p.desc), actions);
        row.addEventListener('click', () => openModal(p));
        list.appendChild(row);
      });
    }

    const backdrop = document.getElementById('modalBackdrop');
    function openModal(p){
      document.getElementById('modalCmdDomain').textContent = `${p.sub}.marcusmoreira.com.br`;

      const title = document.getElementById('modalTitle');
      title.textContent = p.sub;
      title.append(el('span', 'root', '.marcusmoreira.com.br'));

      const st = document.getElementById('modalStatus');
      st.textContent = '';
      const stPill = el('span', 'z-status ' + p.status);
      stPill.append(el('span', 'd'), document.createTextNode(
        `${p.status === 'online' ? 'online' : 'em build'} · desde ${p.year}`
      ));
      st.append(stPill);

      document.getElementById('modalPurpose').textContent = p.purpose;
      document.getElementById('modalYear').textContent = p.year;
      document.getElementById('modalType').textContent = p.type;

      const stack = document.getElementById('modalStack');
      stack.textContent = '';
      p.stack.forEach(s => stack.append(el('span', null, s)));

      document.getElementById('modalVisit').href = linkSeguro(p.url);
      backdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function closeModal(){
      backdrop.classList.remove('open');
      document.body.style.overflow = '';
    }
    document.getElementById('modalClose')?.addEventListener('click', closeModal);
    document.getElementById('modalCloseBtn')?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => { if(e.target === backdrop) closeModal(); });
    document.addEventListener('keydown', (e) => { if(e.key === 'Escape') closeModal(); });
  </script>

</body>
</html>
