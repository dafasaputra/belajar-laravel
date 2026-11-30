<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light dark" />
    <link rel="icon" href="data:," />
    <title>404 — Halaman Tidak Ditemukan</title>
    <style>
      :root {
        --bg: #f7f5f0;
        --surface: #ffffff;
        --ink: #1c1a17;
        --ink-soft: #5c564c;
        --line: #e3ded2;
        --accent: #c8501b;
        --accent-ink: #ffffff;
        --accent-soft: #fbe9df;
        --ghost: #e9e4d8;
        --shadow: 0 18px 40px rgba(28, 26, 23, 0.10);
      }
      @media (prefers-color-scheme: dark) {
        :root {
          --bg: #16140f;
          --surface: #211e18;
          --ink: #f2ede3;
          --ink-soft: #b3ab9c;
          --line: #37322a;
          --accent: #e8703a;
          --accent-ink: #1c120a;
          --accent-soft: #3a2417;
          --ghost: #2b2820;
          --shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
        }
      }

      * { box-sizing: border-box; }
      html, body { height: 100%; }
      body {
        margin: 0;
        background: var(--bg);
        color: var(--ink);
        font-family: "Avenir Next", "Segoe UI", system-ui, -apple-system, sans-serif;
        -webkit-font-smoothing: antialiased;
        display: flex;
        flex-direction: column;
        min-height: 100dvh;
        overflow-x: hidden;
      }

      /* ---------- background grid ---------- */
      .bg-grid {
        position: fixed;
        inset: 0;
        pointer-events: none;
        background-image:
          linear-gradient(var(--line) 1px, transparent 1px),
          linear-gradient(90deg, var(--line) 1px, transparent 1px);
        background-size: 56px 56px;
        opacity: 0.35;
        mask-image: radial-gradient(ellipse 90% 70% at 50% 42%, black 30%, transparent 78%);
        -webkit-mask-image: radial-gradient(ellipse 90% 70% at 50% 42%, black 30%, transparent 78%);
      }

      main {
        position: relative;
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 3rem 1.25rem 2rem;
        max-width: 880px;
        width: 100%;
        margin: 0 auto;
      }

      .status-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-family: ui-monospace, "SF Mono", "Cascadia Code", Menlo, monospace;
        font-size: 0.78rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--ink-soft);
        border: 1px solid var(--line);
        background: var(--surface);
        border-radius: 999px;
        padding: 0.45rem 0.9rem;
        margin-bottom: 1.75rem;
      }
      .status-tag .dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: var(--accent);
        animation: blink 1.6s ease-in-out infinite;
      }
      @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.25; }
      }

      /* ---------- big 404 ---------- */
      .digits {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: clamp(0.25rem, 2vw, 1rem);
        line-height: 0.9;
        user-select: none;
        margin: 0;
      }
      .digit {
        font-size: clamp(7rem, 30vw, 15rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        color: var(--ink);
        display: inline-block;
        transition: transform 0.35s cubic-bezier(0.2, 0.9, 0.3, 1.4);
        will-change: transform;
      }
      .digit.zero {
        position: relative;
        width: clamp(6.2rem, 26vw, 13rem);
        height: clamp(6.2rem, 26vw, 13rem);
        display: grid;
        place-items: center;
      }
      .digit.zero svg {
        width: 100%;
        height: 100%;
        display: block;
      }
      .compass-ring {
        fill: none;
        stroke: var(--ink);
        stroke-width: 10;
      }
      .compass-ticks {
        stroke: var(--ink-soft);
        stroke-width: 3;
        stroke-linecap: round;
      }
      .needle {
        transform-origin: 100px 100px;
        animation: sway 5s ease-in-out infinite;
      }
      @keyframes sway {
        0%, 100% { transform: rotate(-38deg); }
        25% { transform: rotate(24deg); }
        55% { transform: rotate(-12deg); }
        80% { transform: rotate(10deg); }
      }
      .needle-north { fill: var(--accent); }
      .needle-south { fill: var(--ink-soft); }
      .compass-hub { fill: var(--surface); stroke: var(--ink); stroke-width: 5; }

      h1 {
        font-size: clamp(1.7rem, 5.5vw, 2.6rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        margin: 2rem 0 0.75rem;
        text-wrap: balance;
      }
      .lead {
        color: var(--ink-soft);
        font-size: clamp(1rem, 3.4vw, 1.13rem);
        line-height: 1.65;
        max-width: 34rem;
        margin: 0 auto;
        text-wrap: pretty;
      }
      .lead code {
        font-family: ui-monospace, "SF Mono", Menlo, monospace;
        font-size: 0.92em;
        background: var(--accent-soft);
        color: var(--accent);
        padding: 0.12em 0.45em;
        border-radius: 6px;
        overflow-wrap: break-word;
      }

      /* ---------- actions ---------- */
      .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        margin-top: 2.25rem;
      }
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        min-height: 48px;
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        font: inherit;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease;
      }
      .btn:active { transform: translateY(1px) scale(0.99); }
      .btn:focus-visible { outline: 3px solid var(--accent); outline-offset: 3px; }
      .btn-primary {
        background: var(--accent);
        color: var(--accent-ink);
        box-shadow: var(--shadow);
      }
      .btn-primary:hover { filter: brightness(1.07); }
      .btn-ghost {
        background: var(--surface);
        color: var(--ink);
        border-color: var(--line);
      }
      .btn-ghost:hover { border-color: var(--ink-soft); }
      .btn svg { width: 18px; height: 18px; flex: none; }

      /* ---------- helpful links ---------- */
      .links-card {
        margin-top: 3rem;
        width: 100%;
        max-width: 560px;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        box-shadow: var(--shadow);
        padding: 1.25rem 1.5rem 1.4rem;
        text-align: left;
      }
      .links-card h2 {
        font-size: 0.8rem;
        font-family: ui-monospace, "SF Mono", Menlo, monospace;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--ink-soft);
        font-weight: 600;
        margin: 0 0 0.6rem;
      }
      .links-card ul { list-style: none; margin: 0; padding: 0; }
      .links-card li + li { border-top: 1px solid var(--line); }
      .links-card a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        min-height: 48px;
        padding: 0.55rem 0.15rem;
        color: var(--ink);
        text-decoration: none;
        font-weight: 550;
      }
      .links-card a:hover { color: var(--accent); }
      .links-card a .arrow {
        color: var(--ink-soft);
        transition: transform 0.15s ease, color 0.15s ease;
        font-size: 1.05rem;
        line-height: 1;
      }
      .links-card a:hover .arrow { transform: translateX(4px); color: var(--accent); }
      .links-card a small {
        display: block;
        font-weight: 400;
        color: var(--ink-soft);
        font-size: 0.86rem;
        margin-top: 0.1rem;
      }

      footer {
        position: relative;
        text-align: center;
        padding: 1.25rem;
        font-family: ui-monospace, "SF Mono", Menlo, monospace;
        font-size: 0.78rem;
        letter-spacing: 0.06em;
        color: var(--ink-soft);
      }

      @media (prefers-reduced-motion: reduce) {
        .needle, .status-tag .dot { animation: none; }
        .digit, .btn, .links-card a .arrow { transition: none; }
      }
    </style>
  </head>
  <body>
    <div class="bg-grid" aria-hidden="true"></div>

    <main>
      <p class="status-tag"><span class="dot" aria-hidden="true"></span> Error 404 · Not Found</p>

      <p class="digits" id="digits" aria-label="404">
        <span class="digit" data-depth="14">4</span>
        <span class="digit zero" data-depth="26" aria-hidden="true">
          <svg viewBox="0 0 200 200" role="img" aria-label="Kompas">
            <circle class="compass-ring" cx="100" cy="100" r="88" />
            <g class="compass-ticks">
              <line x1="100" y1="24" x2="100" y2="38" />
              <line x1="100" y1="162" x2="100" y2="176" />
              <line x1="24" y1="100" x2="38" y2="100" />
              <line x1="162" y1="100" x2="176" y2="100" />
            </g>
            <g class="needle">
              <polygon class="needle-north" points="100,38 114,100 86,100" />
              <polygon class="needle-south" points="100,162 114,100 86,100" />
            </g>
            <circle class="compass-hub" cx="100" cy="100" r="11" />
          </svg>
        </span>
        <span class="digit" data-depth="14">4</span>
      </p>

      <h1>Halaman ini tidak ditemukan</h1>
      <p class="lead">
        Sepertinya halaman yang kamu cari sudah dipindahkan, dihapus, atau alamatnya
        salah ketik. Alamat yang diminta: <code id="bad-path">halaman ini</code>
      </p>

      <div class="actions">
        <a class="btn btn-primary" href="#">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5" /><path d="M5 9.5V21h14V9.5" /><path d="M9.5 21v-6h5v6" /></svg>
          Kembali ke Beranda
        </a>
        <button class="btn btn-ghost" type="button" id="back-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5" /><path d="m11 18-6-6 6-6" /></svg>
          Halaman Sebelumnya
        </button>
      </div>

      <section class="links-card" aria-labelledby="helpful-heading">
        <h2 id="helpful-heading">Mungkin kamu mencari ini</h2>
        <ul>
          <li>
            <a href="#">
              <span>Beranda<small>Titik awal untuk menjelajahi situs ini</small></span>
              <span class="arrow" aria-hidden="true">→</span>
            </a>
          </li>
          <li>
            <a href="#">
              <span>Pencarian<small>Cari halaman atau konten dengan kata kunci</small></span>
              <span class="arrow" aria-hidden="true">→</span>
            </a>
          </li>
          <li>
            <a href="#">
              <span>Bantuan &amp; Kontak<small>Hubungi kami kalau masih tersesat</small></span>
              <span class="arrow" aria-hidden="true">→</span>
            </a>
          </li>
        </ul>
      </section>
    </main>

    <footer>HTTP 404 — NOT FOUND</footer>

    <script>
      (function () {
        // Show the path that led here, when the page knows it.
        var pathEl = document.getElementById('bad-path');
        try {
          var p = window.location.pathname;
          // Skip internal artifact routes; only show a real requested path.
          if (p && p.length > 1 && p.indexOf('/spaces/') !== 0) {
            pathEl.textContent = p;
          }
        } catch (e) { /* keep the generic label */ }

        // Back button: real history when available, home otherwise.
        document.getElementById('back-btn').addEventListener('click', function () {
          if (window.history.length > 1) {
            window.history.back();
          } else {
            window.location.hash = '';
            window.scrollTo({ top: 0, behavior: 'smooth' });
          }
        });

        // Gentle parallax on the digits (pointer devices only, motion-safe).
        var fine = window.matchMedia('(pointer: fine)').matches;
        var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (fine && !calm) {
          var digits = document.querySelectorAll('#digits .digit');
          var raf = null;
          document.addEventListener('pointermove', function (ev) {
            if (raf) return;
            raf = requestAnimationFrame(function () {
              raf = null;
              var cx = (ev.clientX / window.innerWidth - 0.5);
              var cy = (ev.clientY / window.innerHeight - 0.5);
              digits.forEach(function (d) {
                var depth = parseFloat(d.getAttribute('data-depth')) || 10;
                d.style.transform =
                  'translate(' + (cx * depth).toFixed(1) + 'px,' + (cy * depth).toFixed(1) + 'px)';
              });
            });
          });
        }
      })();
    </script>
  </body>
</html>
