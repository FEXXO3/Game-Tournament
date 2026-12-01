<!DOCTYPE html>
<html lang="es" class="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="shell-type" content="mobile_tab" />
    <title>RF-M06-01 — Consultar ranking general</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <style>
      :root {
        --bg: #0f131d;
        --surface: #111827;
        --text: #dfe2f1;
        --muted: #a7afc8;
        --primary: #ffb599;
        --primary-container: #ff5e00;
        --secondary: #d3fbff;
        --outline: #ab897d;
        --tertiary: #ffba20;
      }

      * { box-sizing: border-box; }
      html, body {
        margin: 0;
        width: 100%;
        min-height: 100%;
        background: var(--bg);
        color: var(--text);
        font-family: "Hanken Grotesk", sans-serif;
      }
      body {
        overscroll-behavior: none;
        min-height: 100vh;
      }
      .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
      .pt-safe { padding-top: env(safe-area-inset-top, 0px); }
      .no-scrollbar::-webkit-scrollbar { display: none; }
      .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              background: '#0f131d',
              surface: '#0f131d',
              'surface-container-lowest': '#0a0e18',
              'surface-container-low': '#171b26',
              'surface-container': '#1c1f2a',
              'surface-container-high': '#262a35',
              'on-surface': '#dfe2f1',
              'on-surface-variant': '#e4bfb1',
              outline: '#ab897d',
              primary: '#ffb599',
              'primary-container': '#ff5e00',
              'on-primary': '#5a1c00',
              secondary: '#d3fbff',
              tertiary: '#ffba20',
            },
            fontFamily: {
              'headline-sm': ['Space Grotesk', 'sans-serif'],
              'label-sm': ['Space Grotesk', 'sans-serif'],
              'body-sm': ['Hanken Grotesk', 'sans-serif'],
              'score-display': ['Space Grotesk', 'sans-serif'],
            }
          }
        }
      };
    </script>
  </head>

  <body class="bg-background font-body-sm text-on-surface antialiased flex min-h-screen flex-col selection:bg-primary-container selection:text-on-primary">
  <?php include 'index.html'; ?>
    <header class="fixed top-0 z-50 w-full bg-surface-container-lowest/85 pt-safe backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.4)]">
      <!--<div class="flex h-16 items-center justify-between gap-2 px-4">
        <div class="flex min-w-0 flex-1 items-center gap-2">
          <img alt="GameTournament Icon" class="h-8 w-auto shrink-0 object-contain" src="https://lh3.googleusercontent.com/aida/AEtjO1XpygqtB-bfcnidEPtOs4YaMzI85kEe1cUA4x150FiO5rNTnH0t95EFvVUZG0FrvyCJCdoBOzQ28UK9ZA3gd5kPv7x1o2oDo_JjYQM1LvPQBkGRu9JxRKvtps0qXNVC80BaY6keTa_H89h3ZBIvV1MW5FgOEqeliqUKrLVhjl0EBdzGv7cyBNCGR194M50_oendvMN_6J693_cD5iSNWZr9nQkJetnxjdtl-w0j4ch2" />
          <div class="min-w-0">
            <div class="truncate text-[15px] font-bold uppercase tracking-tight text-primary">GAMETOUNAMENT</div>
            <div class="truncate text-[10px] uppercase tracking-[0.2em] text-on-surface-variant">Hall of Fame Elo</div>
          </div>
        </div>-->

       <!-- <div class="flex items-center gap-1 shrink-0">
          <button aria-label="Notificaciones" class="flex h-10 w-10 items-center justify-center rounded-lg text-on-surface hover:text-primary-container">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
          </button>
          <div class="h-8 w-8 overflow-hidden rounded-full border border-surface-bright">
            <img alt="Profile" class="h-full w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8kvt0Um8iaKY84SQHDpijWEKzT1Bv6rqwc1VxkR6Pu41M-6sJubqg7IJ9PNmJ8ZYwNXzeKXcXq3R0rG0lGhtK4U4DSq0dWpJ2AVI0hEujW-dNHIx5bL41vq0XDyRZTck4vV5lUbzdsYu1MBJ3hX2Tkvu9q_pOyLEtpQsFTfxgi9sj0ntJcQWBWIgIrGS1pAf34xeHnkntnm_-4gJEQ2pfCSipE0HJoLQCcdgrhfw" />
          </div>
        </div>
      </div>-->
    </header>

    <main class="relative flex w-full flex-1 flex-col space-y-4 bg-surface px-4 pb-24 pt-16">
      <section class="pt-3">
        <div class="flex items-center justify-between rounded-xl border-l-2 border-tertiary bg-gradient-to-r from-surface-container-low via-surface-container to-surface-container-low p-3.5 shadow-sm">
          <div class="flex items-center gap-2.5">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-tertiary/15 text-tertiary">
              <span class="material-symbols-outlined text-[20px]">military_tech</span>
            </div>
            <div>
              <div class="flex items-center gap-1.5">
                <span class="rounded bg-surface-container-lowest px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-tertiary">RF-M06-01</span>
                <span class="text-sm font-bold uppercase text-primary">Ranking general</span>
              </div>
              <p class="mt-0.5 text-[11px] leading-tight text-on-surface-variant">
                Consulta el rendimiento general, puntuación y clasificación por juego o región.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[11px] font-bold uppercase tracking-wider text-outline">2. Seleccionar Juego / Categoría:</span>
          <span class="text-[10px] font-bold text-tertiary">Temporada 2026</span>
        </div>

        <div id="game-chips-list" class="no-scrollbar -mx-4 flex items-center gap-1.5 overflow-x-auto px-4 py-1">
          <button onclick="selectGame(this, 'valorant')" class="game-chip shrink-0 rounded-full bg-primary-container px-3.5 py-1.5 text-xs font-bold text-on-primary shadow-sm">
            <span>🎯 VALORANT</span>
            <span class="ml-1.5 rounded-full bg-on-primary/20 px-1.5 py-0.2 text-[9px]">480 pts</span>
          </button>
          <button onclick="selectGame(this, 'lol')" class="game-chip shrink-0 rounded-full bg-surface-container-low px-3.5 py-1.5 text-xs text-on-surface-variant hover:bg-surface-container">⚔️ LoL Clash</button>
          <button onclick="selectGame(this, 'rocket')" class="game-chip shrink-0 rounded-full bg-surface-container-low px-3.5 py-1.5 text-xs text-on-surface-variant hover:bg-surface-container">🚀 Rocket League</button>
          <button onclick="selectGame(this, 'fighting')" class="game-chip shrink-0 rounded-full bg-surface-container-low px-3.5 py-1.5 text-xs text-on-surface-variant hover:bg-surface-container">🥊 Fighting Masters (Sin datos)</button>
        </div>

        <div class="flex items-center gap-2 pt-1">
          <div class="relative flex-1">
            <select class="w-full appearance-none rounded-lg border border-surface-bright bg-surface-container-low py-1.5 pl-3 pr-7 text-[11px] text-on-surface focus:outline-none">
              <option>Categoría Profesional (Tier 1)</option>
              <option>Comunidad Abierta</option>
              <option>Solo / Dúo</option>
            </select>
            <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1.5 text-base text-outline">expand_more</span>
          </div>
          <div class="relative w-36">
            <input type="text" placeholder="Buscar clan..." class="w-full rounded-lg border border-surface-bright bg-surface-container-low py-1.5 pl-7 pr-2 text-[11px] text-on-surface placeholder:text-outline focus:outline-none" />
            <span class="material-symbols-outlined pointer-events-none absolute left-2 top-1.5 text-sm text-outline">search</span>
          </div>
        </div>
      </section>

      <section id="podium-container" class="space-y-2">
        <div class="grid grid-cols-3 items-end gap-2 pb-1 pt-2">
          <div class="relative flex flex-col items-center rounded-xl border border-surface-bright/40 bg-surface-container-low p-2.5 text-center">
            <span class="-mt-4 flex h-5 w-5 items-center justify-center rounded-full bg-surface-bright text-[10px] font-bold text-secondary">2</span>
            <div class="my-1 flex h-10 w-10 items-center justify-center rounded-full border border-secondary/30 bg-surface-container text-xs font-bold text-secondary">NS</div>
            <span class="max-w-full truncate text-xs font-bold text-white">Nexus Storm</span>
            <span class="mt-1 font-score-display text-xs font-bold text-secondary">480 pts</span>
            <span class="text-[8px] uppercase text-outline">27 PJ · 74% WR</span>
          </div>

          <div class="relative -mt-2 flex flex-col items-center rounded-xl border-2 border-primary-container bg-gradient-to-b from-surface-container-high to-surface-container-low p-3 text-center shadow-lg shadow-primary-container/10">
            <span class="-mt-5 flex h-6 w-6 items-center justify-center rounded-full bg-primary-container text-xs font-bold text-on-primary">👑</span>
            <div class="my-1 flex h-12 w-12 items-center justify-center rounded-full border-2 border-primary-container bg-surface-container text-sm font-bold text-primary-container shadow">VP</div>
            <span class="max-w-full truncate text-xs font-bold text-white">Valkyrie Prime</span>
            <span class="mt-1 font-score-display text-sm font-bold text-primary-container">640 pts</span>
            <span class="text-[8px] font-bold uppercase text-primary-container">Líder · 84% WR</span>
          </div>

          <div class="relative flex flex-col items-center rounded-xl border border-surface-bright/40 bg-surface-container-low p-2.5 text-center">
            <span class="-mt-4 flex h-5 w-5 items-center justify-center rounded-full bg-surface-bright text-[10px] font-bold text-tertiary">3</span>
            <div class="my-1 flex h-10 w-10 items-center justify-center rounded-full border border-tertiary/30 bg-surface-container text-xs font-bold text-tertiary">CT</div>
            <span class="max-w-full truncate text-xs font-bold text-white">Cyber Titans</span>
            <span class="mt-1 font-score-display text-xs font-bold text-tertiary">395 pts</span>
            <span class="text-[8px] uppercase text-outline">25 PJ · 68% WR</span>
          </div>
        </div>
      </section>

      <section id="normal-ranking-section" class="space-y-3">
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-semibold text-on-surface">3. Clasificación General Ordenada</h3>
          <span class="text-[10px] uppercase tracking-wider text-outline">Mayor a Menor</span>
        </div>

        <div class="divide-y divide-surface-bright/20 overflow-hidden rounded-xl border border-surface-bright/40 bg-surface-container-low shadow-md">
          <div class="flex items-center justify-between gap-2 bg-surface-container-lowest/70 p-3">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-container text-[11px] font-bold text-on-primary">1</span>
              <div class="flex h-7 w-7 items-center justify-center rounded bg-surface-container text-xs font-bold text-primary-container">VP</div>
              <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-white">Valkyrie Prime</span>
                <span class="text-[10px] text-on-surface-variant">84% WR · 27 PJ</span>
              </div>
            </div>
            <div class="shrink-0 text-right">
              <span class="font-score-display text-base font-bold tabular-nums text-primary-container">640</span>
              <span class="block text-[8px] uppercase text-outline">PTS</span>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 p-3">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-surface-bright text-[11px] font-bold text-secondary">2</span>
              <div class="flex h-7 w-7 items-center justify-center rounded bg-surface-container text-xs font-bold text-secondary">NS</div>
              <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-white">Nexus Storm</span>
                <span class="text-[10px] text-on-surface-variant">74% WR · 27 PJ</span>
              </div>
            </div>
            <div class="shrink-0 text-right">
              <span class="font-score-display text-base font-bold tabular-nums text-secondary">480</span>
              <span class="block text-[8px] uppercase text-outline">PTS</span>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 p-3">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-surface-bright text-[11px] font-bold text-tertiary">3</span>
              <div class="flex h-7 w-7 items-center justify-center rounded bg-surface-container text-xs font-bold text-tertiary">CT</div>
              <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-white">Cyber Titans</span>
                <span class="text-[10px] text-on-surface-variant">68% WR · 25 PJ</span>
              </div>
            </div>
            <div class="shrink-0 text-right">
              <span class="font-score-display text-base font-bold tabular-nums text-tertiary">395</span>
              <span class="block text-[8px] uppercase text-outline">PTS</span>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 p-3">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-surface-container-high text-[10px] font-bold text-outline">4</span>
              <div class="flex h-7 w-7 items-center justify-center rounded bg-surface-container text-xs font-bold text-outline">SW</div>
              <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-outline">Shadow Wolves</span>
                <span class="text-[10px] text-outline">52% WR · 24 PJ</span>
              </div>
            </div>
            <div class="shrink-0 text-right">
              <span class="font-score-display text-base font-bold tabular-nums text-outline">315</span>
              <span class="block text-[8px] uppercase text-outline">PTS</span>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 p-3">
            <div class="flex min-w-0 items-center gap-2.5">
              <span class="flex h-5 w-5 items-center justify-center rounded-full bg-surface-container-high text-[10px] font-bold text-outline">5</span>
              <div class="flex h-7 w-7 items-center justify-center rounded bg-surface-container text-xs font-bold text-outline">AR</div>
              <div class="min-w-0">
                <span class="block truncate text-xs font-bold text-outline">Afterglow R</span>
                <span class="text-[10px] text-outline">48% WR · 23 PJ</span>
              </div>
            </div>
            <div class="shrink-0 text-right">
              <span class="font-score-display text-base font-bold tabular-nums text-outline">289</span>
              <span class="block text-[8px] uppercase text-outline">PTS</span>
            </div>
          </div>
        </div>
      </section>

      <section id="empty-ranking-section" class="hidden">
        <div class="space-y-3 rounded-xl border border-surface-bright/40 bg-surface-container-low p-8 text-center shadow-md">
          <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-surface-container-lowest text-outline">
            <span class="material-symbols-outlined text-[28px]">military_tech</span>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold text-primary">Todavía no hay ranking disponible</h3>
            <p class="mx-auto max-w-xs text-xs text-on-surface-variant">
              Esta categoría aún no tiene resultados registrados para mostrar la tabla general.
            </p>
          </div>
          <div class="pt-2">
            <button onclick="selectGame(document.querySelector('.game-chip'), 'valorant')" class="rounded-lg bg-surface-container px-4 py-2 text-[11px] font-bold uppercase tracking-wider text-primary-container hover:bg-surface-container-high">
              Ver ranking activo
            </button>
          </div>
        </div>
      </section>
    </main>

    <nav class="fixed bottom-0 z-50 w-full bg-surface-container-lowest/90 pb-safe shadow-[0_-4px_20px_rgba(0,0,0,0.6)] backdrop-blur-xl">
      <div class="flex h-16 items-center justify-around px-3">
        <a class="group flex min-h-[44px] min-w-[56px] flex-col items-center justify-center gap-0.5 text-on-surface-variant transition-colors hover:text-primary-container" href="./Registrar%20resultados.html.html">
          <span class="material-symbols-outlined text-[22px] transition-transform group-hover:scale-105">edit_note</span>
          <span class="text-[10px] uppercase tracking-wide">MARCADOR</span>
        </a>

        <a class="group flex min-h-[44px] min-w-[56px] flex-col items-center justify-center gap-0.5 text-on-surface-variant transition-colors hover:text-primary-container" href="./Tabla%20de%20posiciones.html.html">
          <span class="material-symbols-outlined text-[22px] transition-transform group-hover:scale-105">leaderboard</span>
          <span class="text-[10px] uppercase tracking-wide">POSICIONES</span>
        </a>

        <a class="group -mt-3 flex min-h-[44px] min-w-[56px] flex-col items-center justify-center gap-0.5" href="./Crear%20torneo.html.html">
          <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-primary-container text-on-primary shadow-[0_0_16px_rgba(255,94,0,0.35)] transition-all group-active:scale-95">
            <span class="material-symbols-outlined text-[26px] font-bold">sports_esports</span>
          </div>
          <span class="mt-0.5 text-[9px] font-bold uppercase tracking-wide text-primary-container">EN VIVO</span>
        </a>

        <a class="group flex min-h-[44px] min-w-[56px] flex-col items-center justify-center gap-0.5 text-primary-container transition-colors" href="./Ranking%20general.html.html">
          <span class="material-symbols-outlined text-[22px] transition-transform group-hover:scale-105">military_tech</span>
          <span class="text-[10px] uppercase tracking-wide">RANKING</span>
        </a>
      </div>
    </nav>

    <script>
      function selectGame(btn, gameKey) {
        document.querySelectorAll('.game-chip').forEach((b) => {
          b.className = 'game-chip shrink-0 rounded-full bg-surface-container-low px-3.5 py-1.5 text-xs text-on-surface-variant hover:bg-surface-container';
        });
        btn.className = 'game-chip shrink-0 rounded-full bg-primary-container px-3.5 py-1.5 text-xs font-bold text-on-primary shadow-sm';

        const podium = document.getElementById('podium-container');
        const rankingSection = document.getElementById('normal-ranking-section');
        const emptySection = document.getElementById('empty-ranking-section');

        if (gameKey === 'fighting') {
          podium.classList.add('hidden');
          rankingSection.classList.add('hidden');
          emptySection.classList.remove('hidden');
        } else {
          emptySection.classList.add('hidden');
          podium.classList.remove('hidden');
          rankingSection.classList.remove('hidden');
        }
      }
    </script>
  </body>
</html>