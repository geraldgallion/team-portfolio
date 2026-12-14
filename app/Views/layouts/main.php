<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'WEB3 Group Portfolio — Manga Edition') ?></title>
  <style>
    :root {
      --bg: #050811;
      --panel: rgba(11, 17, 34, 0.88);
      --line: #f8fafc;
      --text: #f8fafc;
      --muted: #94a3b8;
      --cyan: #22d3ee;
      --purple: #c084fc;
      --ok: #34d399;
      --err: #fb7185;
    }
    * { box-sizing: border-box; }

    @keyframes halftoneShift {
      0% { background-position: 0px 0px, 0px 0px, 0% 0%; }
      100% { background-position: 32px 32px, 140px 0px, 0% 0%; }
    }
    @keyframes panelSnapIn {
      0% { opacity: 0; transform: scale(0.93) translateY(18px); }
      70% { opacity: 1; transform: scale(1.015) translateY(-2px); }
      100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes sfxBounce {
      0%, 100% { transform: rotate(7deg) scale(1); }
      50% { transform: rotate(-4deg) scale(1.08); }
    }
    @keyframes btnNeonPulse {
      0%, 100% { box-shadow: 5px 5px 0px #f8fafc, 0 0 18px rgba(34, 211, 238, 0.45); }
      50% { box-shadow: 7px 7px 0px #f8fafc, 0 0 32px rgba(192, 132, 252, 0.75); }
    }
    @keyframes slashSweep {
      0% { transform: translateX(-140%) skewX(-24deg); opacity: 0; }
      35% { opacity: 0.95; }
      100% { transform: translateX(220%) skewX(-24deg); opacity: 0; }
    }
    @keyframes floatCard {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-5px); }
    }
    @keyframes pagePop {
      0% { opacity: 0; transform: translateY(12px) scale(0.99); }
      100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Segoe UI", Arial, sans-serif;
      color: var(--text);
      background:
        radial-gradient(rgba(34, 211, 238, 0.14) 1.5px, transparent 1.5px),
        repeating-linear-gradient(
          -28deg,
          rgba(192, 132, 252, 0.055) 0px,
          rgba(192, 132, 252, 0.055) 2px,
          transparent 2px,
          transparent 16px
        ),
        linear-gradient(155deg, #050811 0%, #0b1124 55%, #140c24 100%);
      background-size: 18px 18px, 100% 100%, 100% 100%;
      animation: halftoneShift 14s linear infinite;
      padding: 32px 20px 64px;
      overflow-x: hidden;
    }

    /* Manga Cover Page */
    .manga-cover {
      position: fixed;
      inset: 0;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background:
        radial-gradient(rgba(34, 211, 238, 0.22) 1.6px, transparent 1.6px),
        repeating-linear-gradient(
          -28deg,
          rgba(192, 132, 252, 0.08) 0px,
          rgba(192, 132, 252, 0.08) 2px,
          transparent 2px,
          transparent 14px
        ),
        linear-gradient(155deg, #050811 0%, #0d1326 55%, #160d29 100%);
      background-size: 16px 16px, 100% 100%, 100% 100%;
      animation: halftoneShift 9s linear infinite;
      transition: transform 0.72s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.55s ease;
    }
    .manga-cover::before {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(circle at center, transparent 42%, rgba(2, 6, 23, 0.82) 100%);
    }
    .manga-cover .slash-beam {
      position: absolute;
      top: -20%;
      left: 0;
      width: 28%;
      height: 140%;
      pointer-events: none;
      opacity: 0;
      background: linear-gradient(90deg, transparent, rgba(34, 211, 238, 0.55), rgba(192, 132, 252, 0.7), transparent);
      filter: blur(2px);
    }
    .manga-cover.is-opening .slash-beam {
      animation: slashSweep 0.65s ease-out forwards;
    }
    .manga-cover.is-open {
      transform: scale(1.08) translateY(-105%);
      opacity: 0;
      pointer-events: none;
    }

    .manga-frame {
      position: relative;
      width: 100%;
      max-width: 800px;
      padding: 36px 28px 32px;
      border-radius: 20px;
      background: rgba(10, 15, 30, 0.92);
      border: 3px solid var(--line);
      box-shadow:
        10px 10px 0px var(--cyan),
        20px 20px 0px rgba(192, 132, 252, 0.45),
        0 24px 60px rgba(0, 0, 0, 0.78);
      text-align: center;
      animation: panelSnapIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .manga-issue {
      position: absolute;
      top: -15px;
      left: 22px;
      padding: 5px 14px;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #060913;
      background: linear-gradient(90deg, var(--cyan), var(--purple));
      border: 2px solid var(--line);
      transform: skewX(-12deg);
    }
    .manga-sfx {
      position: absolute;
      top: -16px;
      right: 22px;
      padding: 4px 12px;
      font-size: 13px;
      font-weight: 900;
      letter-spacing: 0.08em;
      color: var(--text);
      background: #0f172a;
      border: 2px solid var(--cyan);
      animation: sfxBounce 1.8s ease-in-out infinite;
    }
    .manga-title {
      margin: 10px 0 8px;
      font-size: clamp(32px, 6vw, 56px);
      font-weight: 900;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      line-height: 1.05;
      color: var(--text);
      text-shadow:
        3px 3px 0px var(--cyan),
        -2px -2px 0px rgba(192, 132, 252, 0.75);
    }
    .manga-sub {
      margin: 0 auto 22px;
      max-width: 580px;
      color: #cbd5e1;
      font-size: 15px;
      line-height: 1.5;
    }
    .manga-cast {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
      gap: 14px;
      margin-bottom: 26px;
    }
    .manga-mini {
      padding: 14px 12px;
      border-radius: 14px;
      background: rgba(15, 23, 42, 0.88);
      border: 2px solid rgba(248, 250, 252, 0.35);
      box-shadow: 4px 4px 0px rgba(34, 211, 238, 0.35);
      transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
      animation: floatCard 3.2s ease-in-out infinite;
    }
    .manga-mini:nth-child(2) { animation-delay: 0.35s; }
    .manga-mini:nth-child(3) { animation-delay: 0.7s; }
    .manga-mini:hover {
      transform: translateY(-6px) scale(1.02);
      border-color: var(--cyan);
      box-shadow: 6px 6px 0px rgba(192, 132, 252, 0.55);
    }
    .manga-mini img {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--cyan);
      margin-bottom: 8px;
    }
    .manga-mini .m-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--text);
    }
    .manga-mini .m-tag {
      font-size: 12px;
      color: var(--cyan);
    }
    .open-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 36px;
      font-size: 16px;
      font-weight: 900;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #060913;
      background: linear-gradient(90deg, var(--cyan), var(--purple));
      border: 2px solid var(--line);
      border-radius: 12px;
      cursor: pointer;
      animation: btnNeonPulse 2.2s ease-in-out infinite;
      transition: transform 0.15s ease;
    }
    .open-btn:hover {
      transform: translate(-2px, -2px) scale(1.03);
    }

    /* Full Manga Portfolio Theme */
    .wrap { max-width: 1120px; margin: 0 auto; }
    .manga-panel, .glass.card, .card {
      position: relative;
      background: var(--panel);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 2.5px solid var(--line);
      border-radius: 16px;
      box-shadow: 6px 6px 0px var(--cyan), 12px 12px 0px rgba(192, 132, 252, 0.28);
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .manga-panel:hover, .glass.card:hover, .card:hover {
      transform: translate(-2px, -2px);
      box-shadow: 8px 8px 0px var(--purple), 14px 14px 0px rgba(34, 211, 238, 0.35);
    }
    .panel-stamp {
      display: inline-block;
      padding: 3px 10px;
      font-size: 11px;
      font-weight: 900;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #060913;
      background: linear-gradient(90deg, var(--cyan), var(--purple));
      border: 1.5px solid var(--line);
      transform: skewX(-10deg);
      margin-bottom: 10px;
    }

    nav.manga-panel {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      padding: 12px 16px;
      margin-bottom: 26px;
      box-shadow: 5px 5px 0px var(--cyan);
    }
    nav a, .reopen-link {
      color: #cbd5e1;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      border: 1.5px solid transparent;
      background: transparent;
      cursor: pointer;
      font-family: inherit;
      transition: transform 0.15s ease, background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    nav a:hover, nav a.active, .reopen-link:hover {
      color: #060913;
      background: var(--cyan);
      border-color: var(--line);
      transform: skewX(-8deg);
    }
    .reopen-link {
      margin-left: auto;
      color: #f8fafc;
      border-color: var(--purple);
      background: rgba(192, 132, 252, 0.18);
    }
    .reopen-link:hover {
      background: var(--purple);
      color: #060913;
    }

    .hero {
      padding: 28px 30px;
      margin-bottom: 28px;
      overflow: hidden;
    }
    .hero::after {
      content: "SCENE // 01";
      position: absolute;
      top: 14px;
      right: 18px;
      font-size: 11px;
      font-weight: 900;
      letter-spacing: 0.12em;
      color: var(--cyan);
      padding: 3px 9px;
      border: 1.5px solid var(--cyan);
      transform: rotate(3deg);
    }
    h1, .brand-gradient {
      margin: 0 0 8px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: var(--text);
      text-shadow: 2px 2px 0px var(--cyan), -1px -1px 0px rgba(192, 132, 252, 0.65);
    }
    h1 { font-size: clamp(26px, 4vw, 40px); }
    .subtitle { margin: 0; color: #cbd5e1; line-height: 1.6; }

    .page-stage {
      animation: pagePop 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Avatar fix para sa .avatar-ring img sa home_about.php */
    .avatar-ring {
      width: 116px;
      height: 116px;
      margin: 0 auto 14px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      border: 2.5px solid var(--line);
      box-shadow: 0 0 0 3px var(--cyan), 0 0 22px rgba(34, 211, 238, 0.35);
      background: #0f172a;
    }
    .avatar-ring img, .avatar {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .avatar {
      width: 116px;
      height: 116px;
      border-radius: 50%;
      margin: 0 auto 14px;
      border: 2.5px solid var(--line);
      box-shadow: 0 0 0 3px var(--cyan), 0 0 22px rgba(34, 211, 238, 0.35);
      background: #0f172a;
    }

    .skill-pill {
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 4px 10px;
      border-radius: 6px;
      background: rgba(192, 132, 252, 0.16);
      border: 1.5px solid var(--purple);
      color: #f3e8ff;
    }

    .field { margin-bottom: 14px; }
    label {
      display: block;
      font-size: 12px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #e2e8f0;
      margin-bottom: 6px;
    }
    input, textarea {
      width: 100%;
      padding: 11px 14px;
      border-radius: 10px;
      border: 2px solid rgba(248, 250, 252, 0.35);
      background: rgba(2, 6, 23, 0.85);
      color: var(--text);
      font-family: inherit;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: var(--cyan);
      box-shadow: 3px 3px 0px var(--cyan);
    }
    button.submit-btn {
      padding: 12px 22px;
      border-radius: 10px;
      border: 2px solid var(--line);
      cursor: pointer;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      background: linear-gradient(90deg, var(--cyan), var(--purple));
      color: #060913;
      box-shadow: 4px 4px 0px var(--line);
      transition: transform 0.15s ease;
    }
    button.submit-btn:hover {
      transform: translate(-2px, -2px);
    }
    .alert-ok {
      padding: 12px 14px;
      border-radius: 10px;
      margin-bottom: 14px;
      background: rgba(52, 211, 153, 0.16);
      border: 2px solid var(--ok);
      color: #a7f3d0;
    }
    .alert-err {
      padding: 12px 14px;
      border-radius: 10px;
      margin-bottom: 14px;
      background: rgba(251, 113, 133, 0.16);
      border: 2px solid var(--err);
      color: #fecdd3;
    }
  </style>
</head>
<body>
  <div id="mangaCover" class="manga-cover" role="dialog" aria-modal="true" aria-label="Manga Cover Page">
    <div class="slash-beam" aria-hidden="true"></div>
    <div class="manga-frame">
      <div class="manga-issue">VOL. 01 • WEB3 PRELIMS</div>
      <div class="manga-sfx">ドドド!!</div>
      <h2 class="manga-title">TEAM TRINITY:<br>WEB3 CHRONICLE</h2>
      <p class="manga-sub">Official group portfolio cover of Van Gerald Gallion, Ivan George Granil &amp; John Paul Sarmiento.</p>

      <div class="manga-cast">
        <div class="manga-mini">
          <img src="<?= base_url('images/picture2.webp') ?>" alt="Van Gerald Gallion">
          <div class="m-name">Van Gerald Gallion</div>
          <div class="m-tag">VG • Lead Developer &amp; Systems</div>
        </div>
        <div class="manga-mini">
          <img src="<?= base_url('images/picture1.jfif') ?>" alt="Ivan George Granil">
          <div class="m-name">Ivan George Granil</div>
          <div class="m-tag">IG • Frontend &amp; UI Design</div>
        </div>
        <div class="manga-mini">
          <img src="<?= base_url('images/picture3.jfif') ?>" alt="John Paul Sarmiento">
          <div class="m-name">John Paul Sarmiento</div>
          <div class="m-tag">JP • Testing, Docs &amp; Deployment</div>
        </div>
      </div>

      <button type="button" id="openPortfolioBtn" class="open-btn">Open Portfolio →</button>
    </div>
  </div>

  <?php $uri = service('uri'); $seg1 = $uri->getSegment(1) ?? ''; ?>
  <div class="wrap">
    <nav class="manga-panel">
      <a href="<?= site_url('/') ?>" class="<?= $seg1 === '' || $seg1 === 'home' ? 'active' : '' ?>">Home &amp; About</a>
      <a href="<?= site_url('projects') ?>" class="<?= $seg1 === 'projects' ? 'active' : '' ?>">Projects</a>
      <a href="<?= site_url('contact') ?>" class="<?= $seg1 === 'contact' ? 'active' : '' ?>">Contact</a>
      <a href="<?= site_url('school') ?>" class="<?= $seg1 === 'school' ? 'active' : '' ?>">Our School</a>
      <a href="<?= site_url('developers') ?>" class="<?= $seg1 === 'developers' ? 'active' : '' ?>">Developer Info</a>
      <button type="button" id="reopenCoverBtn" class="reopen-link">Manga Cover</button>
    </nav>

    <header class="hero manga-panel">
      <span class="panel-stamp">MANGA EDITION // WEB3</span>
      <h1>Group Portfolio — WEB3</h1>
      <p class="subtitle">Van Gerald Gallion, Ivan George Granil &amp; John Paul Sarmiento</p>
    </header>

    <main class="page-stage">
      <?= $this->renderSection('content') ?>
    </main>
  </div>

  <script>
    (function () {
      const cover = document.getElementById('mangaCover');
      const openBtn = document.getElementById('openPortfolioBtn');
      const reopenBtn = document.getElementById('reopenCoverBtn');
      let isAnimating = false;

      if (!cover) return;

      if (sessionStorage.getItem('mangaCoverDismissed') === '1') {
        cover.classList.add('is-open');
      }

      if (openBtn) {
        openBtn.addEventListener('click', function () {
          if (isAnimating) return;
          isAnimating = true;
          sessionStorage.setItem('mangaCoverDismissed', '1');
          cover.classList.add('is-opening');
          setTimeout(function () {
            cover.classList.add('is-open');
            cover.classList.remove('is-opening');
            isAnimating = false;
          }, 220);
        });
      }

      if (reopenBtn) {
        reopenBtn.addEventListener('click', function () {
          sessionStorage.removeItem('mangaCoverDismissed');
          cover.classList.remove('is-opening');
          cover.classList.remove('is-open');
        });
      }
    })();
  </script>
</body>
</html>