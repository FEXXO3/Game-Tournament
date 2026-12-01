<!DOCTYPE html>
<html class="dark" lang="es">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover" name="viewport">
  <meta content="mobile_tab" name="shell-type">
  <title>Game-Tournament - Kinetic Obsidian</title>
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&amp;family=Space+Mono:ital,wght@0,400;0,700;1,400&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
  <style>
    @layer base {

      html,
      body {
        width: 100vw;
        margin: 0;
        padding: 0;
      }

      body {
        overscroll-behavior: none;
      }

      .pb-safe {
        padding-bottom: env(safe-area-inset-bottom, 0px);
      }

      .pt-safe {
        padding-top: env(safe-area-inset-top, 0px);
      }

      main>:first-child {
        margin-top: 0 !important;
      }

      main>:last-child {
        margin-bottom: 0 !important;
      }
    }

    ::-webkit-scrollbar {
      display: none;
    }
  </style>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "tertiary-container": "#c08a00",
            "secondary-fixed": "#7df4ff",
            "surface-tint": "#ffb599",
            "on-secondary-fixed": "#002022",
            "on-secondary": "#00363a",
            "secondary": "#d3fbff",
            "surface-container-lowest": "#0c0e12",
            "surface-bright": "#37393e",
            "error": "#ffb4ab",
            "surface": "#111317",
            "primary": "#ffb599",
            "on-tertiary": "#412d00",
            "on-tertiary-fixed-variant": "#5e4200",
            "on-error": "#690005",
            "surface-variant": "#333539",
            "inverse-on-surface": "#2f3035",
            "tertiary": "#ffba20",
            "on-primary": "#5a1c00",
            "surface-container-high": "#282a2e",
            "secondary-fixed-dim": "#00dbe9",
            "primary-fixed-dim": "#ffb599",
            "on-primary-fixed-variant": "#7f2b00",
            "background": "#111317",
            "on-secondary-fixed-variant": "#004f54",
            "primary-container": "#ff5e00",
            "outline-variant": "#2d3139",
            "on-background": "#e2e2e8",
            "secondary-container": "#00eefc",
            "on-tertiary-fixed": "#271900",
            "surface-container": "#1e2024",
            "inverse-primary": "#a63b00",
            "on-tertiary-container": "#3c2900",
            "inverse-surface": "#e2e2e8",
            "on-error-container": "#ffdad6",
            "primary-fixed": "#ffdbce",
            "outline": "#ab897d",
            "on-primary-fixed": "#370e00",
            "on-secondary-container": "#00686f",
            "tertiary-fixed-dim": "#ffba20",
            "on-surface": "#e2e2e8",
            "error-container": "#93000a",
            "surface-container-highest": "#333539",
            "on-surface-variant": "#e4bfb1",
            "surface-dim": "#111317",
            "on-primary-container": "#531900",
            "tertiary-fixed": "#ffdea8",
            "surface-container-low": "#1a1c20"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-2xl": "2rem",
            "margin": "1rem",
            "gutter-md": "1rem",
            "space-xl": "1.5rem",
            "margin-md": "1.5rem",
            "gutter": "0.75rem",
            "space-lg": "1rem",
            "space-md": "0.75rem",
            "space-xs": "0.25rem",
            "space-sm": "0.5rem"
          },
          "fontFamily": {
            "headline": ["Space Grotesk", "sans-serif"],
            "display": ["Space Grotesk", "sans-serif"],
            "body": ["Space Grotesk", "sans-serif"],
            "label": ["Space Mono", "monospace"]
          }
        },
      },
    }
  </script>
  <style>
    body {
      min-height: max(884px, 100dvh);
      font-family: 'Space Grotesk', sans-serif;
    }

    .font-mono-tag {
      font-family: 'Space Mono', monospace;
    }
  </style>
</head>

<body class="bg-background text-on-surface flex flex-col min-h-screen selection:bg-primary-container selection:text-white">
  <?php include 'idex barra de navegacion.html'; ?>
  <header class="fixed top-0 w-full z-50 pt-safe bg-surface-container-lowest/90 backdrop-blur-xl border-b border-outline-variant/60 shadow-[0_4px_20px_rgba(0,0,0,0.6)]">
    <div class="h-16 px-margin flex items-center justify-between gap-space-sm">
      <div class="flex items-center gap-space-sm min-w-0 flex-1"><img alt="Apex Esports Arena Logo" class="h-8 w-auto object-contain shrink-0 filter drop-shadow-[0_0_8px_rgba(255,94,0,0.3)]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqWfM-wvQ-Dtsg1zPRN36fMUqCmEsS3M4GdgdsN0Ofwg3vXt_XfqMDEUikQJmyhRSiX80yHnYpEfUidN0u7Lx_b-BR5NM9TpZhFC0TJBPCJgJrRsQo1FiYMm_gEXQtOLKlLTF4NdeAo-zsf-aBpYvh1QIyKtXvDNS7fgjbvSK3z64zdlwhyK0QvcPH3BEiKYPhqiTtUEWef6BzewSjn-qcngtsM97PXmc2FSGoFd4">
        <div class="flex flex-col min-w-0">
          <div class="flex items-center gap-1.5">
            <span class="font-mono-tag text-[10px] text-primary-container font-bold tracking-widest uppercase truncate">GAME
              TOURNAMENT</span>
              <span class="text-zinc-600 text-xs">•</span>
              <span class="font-mono-tag text-[10px] text-zinc-400 uppercase tracking-wider truncate">BRACKETS</span>
            </div>
          <button class="flex items-center gap-1 text-left min-w-0 text-on-surface hover:text-primary transition-colors group">
            <span class="text-sm font-bold tracking-tight truncate group-hover:text-primary-container transition-colors">Valorant
              Masters 2025 - Liga Regional</span>
              <span class="material-symbols-outlined text-base text-primary-container shrink-0">arrow_drop_down</span></button>
        </div>
      </div>
      <div class="flex items-center gap-space-xs shrink-0">
        <button class="w-10 h-10 relative flex items-center justify-center rounded-lg bg-surface-container-low border border-outline-variant text-zinc-400 hover:text-on-surface transition-colors"><span
            class="material-symbols-outlined text-xl">notifications</span>
            <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-primary-container shadow-[0_0_6px_#ff5e00]"></span></button>
        <div class="w-10 h-10 flex items-center justify-center">
          <img alt="Profile"class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-container/40" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyVQwJGfAi76FbxLLd5_rqCuUDpvXpa3A3DuiauYFKWJs9MhFier3Odp1vwiS8jnnHQ18EB12l-3Zpft0CI-gpxRRAa3piiJVjOa02JGlXzLycM12jzovS27f4CkrlDvW59vHF5jtvRiSTqZSaR_aat1T3ybkhkskJiuOPqnINZ-cgJbBarZ4JRrmGCD_V9VxI-A1SuYYBmdjysJxWH8WbxOyun_QkrF7MNu-BAWE">
        </div>
      </div>
    </div>
  </header>
  <main class="flex flex-col relative w-full pt-16 bg-surface">
    <div class="flex flex-col w-full pb-24">
      <!-- Top Match Status Header (Kinetic Obsidian) -->
      <div class="relative bg-surface-container-low border-b border-outline-variant px-margin py-space-md shadow-lg overflow-hidden">
        <!-- Volcanic kinetic glow subtle highlight -->
        <div class="absolute -top-12 left-1/2 -translate-x-1/2 w-80 h-24 bg-primary-container/15 blur-3xl pointer-events-none rounded-full">
        </div>
        <!-- Match Stage & Live Pill -->
        <div class="flex items-center justify-between gap-space-sm mb-space-sm relative z-10">
          <div class="flex items-center gap-space-xs">
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-container opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary-container shadow-[0_0_8px_#ff5e00]"></span>
            </span>
            <span class="font-mono-tag text-[11px] font-bold text-primary-container tracking-wider uppercase">FASE DE
              VETO BO3</span>
            <span class="text-zinc-600 text-xs">•</span>
            <span class="font-mono-tag text-[10px] text-zinc-300 font-bold uppercase bg-surface-container-high border border-outline-variant px-2 py-0.5 rounded">CUARTOS
              #1</span>
          </div>
          <div class="flex items-center gap-1.5 bg-surface-container-lowest/90 border border-outline-variant/80 px-2.5 py-1 rounded-full shadow-inner">
            <span class="material-symbols-outlined text-sm text-secondary-fixed">shield_person</span>
            <span class="font-mono-tag text-[10px] font-bold text-zinc-300 uppercase tracking-wider">ÁRBITRO: REF-04
              (ACTIVO)</span>
          </div>
        </div>
        <!-- Score & Teams Layout -->
        <div class="grid grid-cols-7 items-center gap-space-xs relative z-10">
          <!-- Team A: KRÜ Academy -->
          <div class="col-span-3 flex items-center gap-space-sm bg-surface-container border border-outline-variant p-space-sm rounded-lg shadow-sm">
            <div class="relative shrink-0">
              <img class="w-10 h-10 rounded-md object-cover ring-1 ring-outline-variant shadow-sm" data-alt="Cyberpunk stylized esports team emblem for KRU Academy with hot pink and neon white geometric fox mascot on dark carbon shield" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBTTwZULEvrku0XtIv211sbmeAROIHFUw2F9bCq4CdehKgRjwU0JhcP4PgxlsguZj-qbypM2Dxj1NRB9XGZralUtwAItOzvrYoIM0LXwo19N6tzvCCIGFNBpEFzsiEWsH2Y-BIUs2bzccEZca8qTGcRKD3Kckn70BBrfpoIjCInvY1DM9d_ka6nq9I2v6a2kPzmfiwHk_vFufmVZNGI6AXgGfRlHkMPiQ9nmZZzyHQ">
              <span class="absolute -bottom-1 -right-1 bg-surface-container-lowest border border-outline-variant text-primary-container font-mono-tag text-[10px] font-bold px-1 rounded">#1</span>
            </div>
            <div class="flex flex-col min-w-0">
              <div class="flex items-center gap-1">
                <span class="text-sm font-bold text-on-surface truncate">KRÜ Acd</span>
              </div>
              <span class="font-mono-tag text-[11px] text-zinc-400 truncate">Cap: @leazo_vlr</span>
            </div>
          </div>
          <!-- VS & Score Center Block -->
          <div class="col-span-1 flex flex-col items-center justify-center">
            <div class="flex items-center gap-1.5 bg-surface-container-lowest border border-outline-variant px-2.5 py-1 rounded shadow-inner">
              <span class="font-mono-tag text-lg font-bold text-primary-container">0</span>
              <span class="font-mono-tag text-xs text-zinc-500">:</span>
              <span class="font-mono-tag text-lg font-bold text-on-surface">0</span>
            </div>
            <span class="font-mono-tag text-[10px] text-zinc-400 mt-1 uppercase font-bold tracking-widest">BO3</span>
          </div>
          <!-- Team B: Furious Gaming -->
          <div class="col-span-3 flex items-center justify-end gap-space-sm bg-surface-container border border-outline-variant p-space-sm rounded-lg shadow-sm text-right">
            <div class="flex flex-col min-w-0 items-end">
              <div class="flex items-center gap-1 justify-end">
                <span class="text-sm font-bold text-on-surface truncate">Furious</span>
              </div>
              <span class="font-mono-tag text-[11px] text-zinc-400 truncate">Cap: @nbl_aim</span>
            </div>
            <div class="relative shrink-0">
              <img class="w-10 h-10 rounded-md object-cover ring-1 ring-outline-variant shadow-sm" data-alt="High contrast ferocious skull and cyber-flames esports crest for Furious Gaming team with violet and electric cyan neon accents" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDC4N5zFHYurMUXmT-CyjpC8AQkUXNdwl3O334xHq6Nuh2p9hydaqGop2s1SywCneQd1ukXki0cYhmdA82wVzSu9XtPTXMrQQz8yTnaf-TwQIMiop7mxdVFxNt1mSwmBNd76Gp0dxaZya5PjZy4OPPVF78Qdoc7z-29DiwvtsQiud3_pUlJ3TJqWYnREghnWx7Ip3cCunc0Bi90hoMrH1Coynz0ZCV-QVvf515i8oM">
              <span class="absolute -bottom-1 -left-1 bg-surface-container-lowest border border-outline-variant text-secondary-fixed font-mono-tag text-[10px] font-bold px-1 rounded">#8</span>
            </div>
          </div>
        </div>
        <!-- Active Turn Countdown Bar -->
        <div  class="mt-space-md bg-surface-container-high border border-outline-variant rounded-lg p-space-sm flex items-center justify-between gap-space-sm shadow-md">
          <div class="flex items-center gap-space-sm min-w-0">
            <div class="w-8 h-8 rounded bg-primary-container/20 border border-primary-container/40 flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-primary-container animate-pulse text-lg">timer</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="font-mono-tag text-[10px] text-primary-container uppercase font-bold tracking-widest">TURNO
                ACTUAL</span>
              <span class="text-xs font-bold text-on-surface truncate uppercase tracking-tight">FURIOUS GAMING (PICK
                MAPA 2)</span>
            </div>
          </div>
          <div class="flex items-center gap-space-xs shrink-0">
            <div
              class="bg-surface-container-lowest border border-primary-container/50 px-2.5 py-1 rounded shadow-inner">
              <span class="font-mono-tag text-base text-primary-container font-bold tracking-wider" id="countdown-timer">00:00</span>
            </div>
            <button class="bg-surface-variant hover:bg-surface-bright text-on-surface border border-outline-variant text-xs font-mono-tag font-bold px-2.5 py-1.5 rounded transition-all active:scale-95 shadow-sm flex items-center gap-1 hover:border-primary-container" id="extend-time-btn">
              <span class="material-symbols-outlined text-sm text-primary-container">more_time</span>
              <span class="">+30s</span>
            </button>
          </div>
        </div>
      </div>
      <!-- Main Content Body -->
      <div class="px-margin pt-space-lg flex flex-col gap-space-xl">
        <!-- Pick & Ban Protocol Stepper -->
        <section class="flex flex-col gap-space-sm">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary-container text-lg">alt_route</span>
              <h2 class="text-sm font-bold text-on-surface tracking-tight uppercase">Secuencia Bo3 Pick &amp; Ban</h2>
            </div>
            <span class="font-mono-tag text-[10px] bg-surface-container-high border border-outline-variant px-2 py-0.5 text-zinc-300 font-bold rounded">4
              / 5 COMPLETADOS</span>
          </div>
          <!-- Steps Timeline Carousel/List -->
          <div class="flex flex-col gap-1.5">
            <!-- Step 1: KRU BAN -->
            <div class="flex items-center justify-between bg-surface-container border border-outline-variant/70 p-space-sm rounded-md shadow-sm">
              <div class="flex items-center gap-space-sm">
                <span class="w-5 h-5 rounded-full bg-error-container/80 border border-error/50 text-on-error font-mono-tag text-[11px] flex items-center justify-center font-bold">1</span>
                <div class="flex flex-col">
                  <span class="text-xs font-semibold text-on-surface">KRÜ Academy</span>
                  <span class="font-mono-tag text-[10px] text-error uppercase font-bold tracking-wider">BAN MAPA</span>
                </div>
              </div>
              <div class="flex items-center gap-space-sm">
                <span class="text-xs font-bold line-through text-zinc-500 tracking-wider">BIND</span>
                <span class="material-symbols-outlined text-error text-lg">block</span>
              </div>
            </div>
            <!-- Step 2: FURIOUS BAN -->
            <div class="flex items-center justify-between bg-surface-container border border-outline-variant/70 p-space-sm rounded-md shadow-sm">
              <div class="flex items-center gap-space-sm">
                <span class="w-5 h-5 rounded-full bg-error-container/80 border border-error/50 text-on-error font-mono-tag text-[11px] flex items-center justify-center font-bold">2</span>
                <div class="flex flex-col">
                  <span class="text-xs font-semibold text-on-surface">Furious Gaming</span>
                  <span class="font-mono-tag text-[10px] text-error uppercase font-bold tracking-wider">BAN MAPA</span>
                </div>
              </div>
              <div class="flex items-center gap-space-sm">
                <span class="text-xs font-bold line-through text-zinc-500 tracking-wider">LOTUS</span>
                <span class="material-symbols-outlined text-error text-lg">block</span>
              </div>
            </div>
            <!-- Step 3: KRU PICK ASCENT -->
            <div class="flex items-center justify-between bg-surface-container border border-outline-variant/70 p-space-sm rounded-md shadow-sm">
              <div class="flex items-center gap-space-sm">
                <span class="w-5 h-5 rounded-full bg-primary-container text-white font-mono-tag text-[11px] flex items-center justify-center font-bold shadow-[0_0_8px_#ff5e00]">3</span>
                <div class="flex flex-col">
                  <span class="text-xs font-semibold text-primary-container">KRÜ Academy</span>
                  <span class="font-mono-tag text-[10px] text-primary uppercase font-bold tracking-wider">PICK MAPA
                    1</span>
                </div>
              </div>
              <div class="flex items-center gap-space-sm text-right">
                <div>
                  <div class="text-xs text-primary-container font-bold tracking-wide">ASCENT</div>
                  <div class="font-mono-tag text-[10px] text-zinc-400">FURIOUS: DEFENSA</div>
                </div>
                <span class="material-symbols-outlined text-primary-container text-lg">check_circle</span>
              </div>
            </div>
            <!-- Step 4: FURIOUS PICK SUNSET (ACTIVE) -->
            <div class="flex items-center justify-between bg-surface-container-high border-2 border-primary-container/80 p-space-sm rounded-md shadow-lg relative overflow-hidden">
              <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary-container"></div>
              <div class="flex items-center gap-space-sm pl-1">
                <span  class="w-5 h-5 rounded-full bg-primary-container text-white font-mono-tag text-[11px] flex items-center justify-center font-bold animate-pulse shadow-[0_0_8px_#ff5e00]">4</span>
                <div class="flex flex-col">
                  <span class="text-xs font-semibold text-on-surface">Furious Gaming</span>
                  <span class="font-mono-tag text-[10px] text-primary-container uppercase font-bold tracking-wider">PICK
                    MAPA 2 (CONFIRMADO)</span>
                </div>
              </div>
              <div class="flex items-center gap-space-sm text-right">
                <div>
                  <div class="text-xs text-on-surface font-bold tracking-wide">SUNSET</div>
                  <div class="font-mono-tag text-[10px] text-primary-container font-semibold">KRÜ: ATAQUE</div>
                </div>
                <span class="material-symbols-outlined text-primary-container text-lg">verified</span>
              </div>
            </div>
            <!-- Step 5: DECIDER HAVEN -->
            <div class="flex items-center justify-between bg-surface-container border border-outline-variant/70 p-space-sm rounded-md shadow-sm">
              <div class="flex items-center gap-space-sm">
                <span class="w-5 h-5 rounded-full bg-tertiary-container/80 text-black font-mono-tag text-[11px] flex items-center justify-center font-bold">5</span>
                <div class="flex flex-col">
                  <span class="text-xs font-semibold text-tertiary">Decider Restante</span>
                  <span class="font-mono-tag text-[10px] text-tertiary uppercase font-bold tracking-wider">MAPA 3
                    (DESEMPATE)</span>
                </div>
              </div>
              <div class="flex items-center gap-space-sm text-right">
                <div>
                  <div class="text-xs text-tertiary font-bold tracking-wide">HAVEN</div>
                  <div class="font-mono-tag text-[10px] text-zinc-400">KNIFE ROUND LADO</div>
                </div>
                <span class="material-symbols-outlined text-tertiary text-lg">balance</span>
              </div>
            </div>
          </div>
        </section>
        <!-- Visual Interactive Map Pool Grid -->
        <section class="flex flex-col gap-space-sm">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary-container text-lg">map</span>
              <h2 class="text-sm font-bold text-on-surface uppercase">Map Pool Oficial (7)</h2>
            </div>
            <span class="font-mono-tag text-[10px] text-zinc-400 uppercase tracking-widest font-bold">COMPETITIVE
              S9</span>
          </div>
          <!-- Maps 2-column tactical grid -->
          <div class="grid grid-cols-2 gap-space-sm">
            <!-- Ascent (Picked KRU - Map 1) -->
            <div class="relative bg-surface-container border border-primary-container/80 rounded-lg overflow-hidden shadow-lg flex flex-col group">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover" data-alt="Tactical aerial perspective of Valorant Ascent map with Venetian architecture, courtyard arches, and high-tech defense barrier pillars in neon dusk lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzvW33tIAa4Pkkyry6RTk1edoAtLoA52zkw-EEnNr4NDBRo-vyl_w3d-pp99CbK8eUvSqbGXqo8DHJD7wxvLimrM_YflXtTm4tucHmazhurTM9S7sNAv6ZTd87I7htQLLDUlKGbL5b9QYSZkC5PCjwrRTUdElUF2NMPBd0RUc7qui9kkRwPNbr-rnhA7f88jf6Q2U_aPFp3zRB_Uw-DiDpfNUDHm-qrfQUZKZ_fnM">
                <div  class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/40 to-transparent">
                </div>
                <span class="absolute top-2 left-2 bg-primary-container text-white font-mono-tag text-[9px] px-2 py-0.5 rounded font-bold uppercase shadow-sm">MAPA
                  1 • PICK KRÜ</span>
                <span class="absolute top-2 right-2 bg-surface-container-lowest/90 border border-outline-variant text-primary font-mono-tag text-[9px] px-1.5 py-0.5 rounded font-bold">DEF:
                  FURIOUS</span>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <div>
                  <span class="text-xs font-bold text-on-surface tracking-wide">ASCENT</span>
                  <p class="font-mono-tag text-[10px] text-primary-container font-semibold">Listo para lanzar</p>
                </div>
                <span class="material-symbols-outlined text-primary-container text-xl">play_circle</span>
              </div>
            </div>
            <!-- Sunset (Picked Furious - Map 2) -->
            <div class="relative bg-surface-container border border-outline-variant rounded-lg overflow-hidden shadow-md flex flex-col group">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover" data-alt="Cinematic neon sunset illuminated futuristic Los Angeles esports map with food trucks, alleyways and holographic boba store" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA-GzbJdMSrLAewl3vnGSiPOl_syKs2Z2hNnxGhs0NXxGxIIpZStSMu1PmXAhm9lqT6P99wyhVKa2y8oB4jjexRYKACxpIq85kCTUvIcJ3caK3mjFax0YnGAsYso开设edPrWoxZrLxAprTnWaX0tL2uR9LyquTW3Z2Ez3MGZEYoGg8o3EyoeYQ7VjRZla_XIEiCrUejS6h-fKVMFD890Fry9TizlfClq9FPNIehFegY">
                <div class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/40 to-transparent">
                </div>
                <span class="absolute top-2 left-2 bg-surface-bright border border-outline-variant text-on-surface font-mono-tag text-[9px] px-2 py-0.5 rounded font-bold uppercase shadow-sm">MAPA
                  2 • PICK FUR</span>
                <span class="absolute top-2 right-2 bg-surface-container-lowest/90 border border-outline-variant text-zinc-300 font-mono-tag text-[9px] px-1.5 py-0.5 rounded font-bold">ATK:
                  KRÜ</span>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <div>
                  <span class="text-xs font-bold text-on-surface tracking-wide">SUNSET</span>
                  <p class="font-mono-tag text-[10px] text-zinc-400">Pick Confirmado</p>
                </div>
                <span class="material-symbols-outlined text-primary-container text-xl">check_circle</span>
              </div>
            </div>
            <!-- Haven (Decider Map 3) -->
            <div class="relative bg-surface-container border border-outline-variant rounded-lg overflow-hidden shadow-md flex flex-col group">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover" data-alt="Scenic Asian monastery mountain esports map Haven with three bomb sites pagoda buildings and tactical neon banners"  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZfCItku9vXwdltXmgzl8Pn4VGyHCz6_4ElvrBJrEkxKd_ptOQR86Gwv3IT3zyJnFruhEcCJ7kOILSEuwB7gbU8q4tcohyoBMrA1cv5hx8dPgzLgAm01vYTBPDx9bhPdQ2fyOy421WaNGQ1aS0-K9SEFB8bJ9EtMNV6HrkGGeURlScIP_KxmtXG9HEtGTirbe3565L6WaZZi5JyBRBtO95pd_C0Z2fVj8gYYL7Uek">
                <div  class="absolute inset-0 bg-gradient-to-t from-surface-container via-surface-container/40 to-transparent">
                </div>
                <span class="absolute top-2 left-2 bg-tertiary-container text-black font-mono-tag text-[9px] px-2 py-0.5 rounded font-bold uppercase shadow-sm">DECIDER
                  • MAPA 3</span>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <div>
                  <span class="text-xs font-bold text-on-surface tracking-wide">HAVEN</span>
                  <p class="font-mono-tag text-[10px] text-tertiary">Sorteo Cuchillos</p>
                </div>
                <span class="material-symbols-outlined text-tertiary text-xl">military_tech</span>
              </div>
            </div>
            <!-- Bind (Banned by KRU) -->
            <div class="relative bg-surface-container border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col opacity-60">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover grayscale"data-alt="Desert laboratory teleport facility esports map Bind with sand dunes and sci-fi portals in harsh noon daylight"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCawpba98kDJOTqyTn9oTCukwGlCPJSF2mhjRnH0h-sU_wuxVBo9Wkb2vsT12hMZ8Ynn61bh0C_dJHAd0CK1_32X8cjrMvBakgSQq3KzRTzZwNqnYYb4n3j0v00yywOiYPu-6y6ysbiF3bb9Lrt0_gHY6hffW9ntSr4Zucc-OO4GRyZdAK02iD1JhBNCS74HLV0d7bVgvkRrQWpy1gXnDATyssFtqxq9mh014CY2Vk">
                <div class="absolute inset-0 bg-surface-container-lowest/80 flex flex-col items-center justify-center gap-1">
                  <span class="material-symbols-outlined text-error text-3xl font-bold">cancel</span>
                  <span class="font-mono-tag text-[10px] text-error font-bold uppercase tracking-wider bg-surface-container-lowest/90 border border-error/40 px-2 py-0.5 rounded">BAN
                    KRÜ</span>
                </div>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <span class="text-xs font-bold line-through text-zinc-500 tracking-wide">BIND</span>
                <span class="font-mono-tag text-[10px] text-error font-semibold">DESESTIMADO</span>
              </div>
            </div>
            <!-- Lotus (Banned by Furious) -->
            <div class="relative bg-surface-container border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col opacity-60">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover grayscale" data-alt="Ancient stone carved stepwell temple lotus map with rotating stone doors and lush jungle vines under cybernetic mist"  src="https://lh3.googleusercontent.com/aida-public/AB6AXuD31zWGr6fYzzqHtzrZH9RnEWFLpeO0JwfkFC6Rrh5b5sAJSt4Ax6pfgjYrkOMzpWB9B0khqfK1XIngr20rQy4VdGySyw5aLk8NbG3_nXBIxJZh5d2FsrnzgkmCbD_br70oj-GTZ7fEFBR3UQilECi66SHOLjwXGVcdnfIj_ENQM2AwHN-Gcq50nv1ZH85E-k74XNHv1vBWTRMyjUfjwGgSxvcoMQ0XR4BPoI6ODIc">
                <div class="absolute inset-0 bg-surface-container-lowest/80 flex flex-col items-center justify-center gap-1">
                  <span class="material-symbols-outlined text-error text-3xl font-bold">cancel</span>
                  <span class="font-mono-tag text-[10px] text-error font-bold uppercase tracking-wider bg-surface-container-lowest/90 border border-error/40 px-2 py-0.5 rounded">BAN
                    FURIOUS</span>
                </div>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <span class="text-xs font-bold line-through text-zinc-500 tracking-wide">LOTUS</span>
                <span class="font-mono-tag text-[10px] text-error font-semibold">DESESTIMADO</span>
              </div>
            </div>
            <!-- Split (Remaining Unpicked) -->
            <div class="relative bg-surface-container border border-outline-variant rounded-lg overflow-hidden shadow-sm flex flex-col opacity-40">
              <div class="relative h-28 w-full">
                <img class="w-full h-full object-cover grayscale" data-alt="Urban Tokyo train station district map Split with neon billboards rainy asphalt and tactical skywalks"  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtgfc7voxblslCfUkxBkgsm_q53doZa1jPZT7VPH7ViH6agp_1oh6u2tpUw3CUFOSq5Zb8aS5dywjWFvN8jvJasc3FHBoM4OXl31NpEsrd_q0xFnN5J2P_h62KTKVR0F8rgUHSekje8-lU2PCpgr2hQaHg0B6A7IUBbNbfgelAFUZYupoihraLxpm9laENcUSutgkf617J0g47TH_fmoIV9xogRTUi7GuWBWrnisw">
                <div class="absolute inset-0 bg-surface-container-lowest/70 flex items-center justify-center">
                  <span  class="font-mono-tag text-[10px] text-zinc-400 font-bold uppercase tracking-wider bg-surface-container-lowest/90 border border-outline-variant px-2 py-0.5 rounded">NO
                    UTILIZADO</span>
                </div>
              </div>
              <div class="p-space-sm flex items-center justify-between bg-surface-container">
                <span class="text-xs font-bold line-through text-zinc-600 tracking-wide">SPLIT</span>
                <span class="font-mono-tag text-[10px] text-zinc-500">RESCINDIDO</span>
              </div>
            </div>
          </div>
        </section>
        <!-- Tournament Operations & Server Room Card (Kinetic Obsidian) -->
        <section class="bg-surface-container border border-outline-variant rounded-xl p-space-md shadow-xl flex flex-col gap-space-md">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary-container text-lg">dns</span>
              <h3 class="text-xs font-bold text-on-surface uppercase tracking-wide">Operaciones de Sala &amp; Lobby</h3>
            </div>
            <div class="flex items-center gap-1.5 bg-emerald-950/40 border border-emerald-500/30 px-2 py-0.5 rounded">
              <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_#34d399]"></span>
              <span class="font-mono-tag text-[10px] text-emerald-300 font-bold">10/10 READY</span>
            </div>
          </div>
          <!-- Custom Match Code Block -->
          <div class="flex flex-col gap-1">
            <span class="font-mono-tag text-[10px] text-zinc-400 uppercase tracking-widest font-bold">CÓDIGO DE LOBBY
              TOURNAMENT PRIVADO</span>
            <div  class="flex items-center justify-between bg-surface-container-lowest border border-outline-variant px-space-md py-space-sm rounded-lg shadow-inner">
              <span class="font-mono-tag text-base font-bold text-primary-container tracking-wider" id="lobby-code">APEX-LATAM-Q1-982</span>
              <button class="bg-surface-variant hover:bg-surface-bright text-on-surface border border-outline-variant px-3 py-1.5 rounded font-mono-tag text-xs font-bold flex items-center gap-1.5 active:scale-95 transition-all hover:border-primary-container"  id="copy-btn">
                <span class="material-symbols-outlined text-sm">content_copy</span>
                <span id="copy-btn-text" class="">COPIAR</span>
              </button>
            </div>
          </div>
          <!-- Telemetry Specs List -->
          <div class="grid grid-cols-2 gap-space-sm">
            <div class="bg-surface-container-low border border-outline-variant/80 p-space-sm rounded-lg flex flex-col gap-0.5">
              <span class="font-mono-tag text-[10px] text-zinc-400 uppercase">SERVIDOR DEDICADO</span>
              <span class="text-xs font-bold text-on-surface">Santiago 01 (AWS)</span>
              <span class="font-mono-tag text-[10px] text-emerald-400 font-semibold">Ping promedio: 14ms</span>
            </div>
            <div class="bg-surface-container-low border border-outline-variant/80 p-space-sm rounded-lg flex flex-col gap-0.5">
              <span class="font-mono-tag text-[10px] text-zinc-400 uppercase">BROADCAST FEED</span>
              <div class="flex items-center gap-1">
                <span class="text-xs font-bold text-secondary">Desk A (Main ESP)</span>
                <span class="material-symbols-outlined text-secondary text-sm">live_tv</span>
              </div>
              <span class="font-mono-tag text-[10px] text-zinc-400 truncate">Twitch / ApexArenaVLR</span>
            </div>
          </div>
          <!-- Quick Roster Verification Micro-bar -->
          <div  class="bg-surface-container-lowest/80 border border-outline-variant/60 p-space-sm rounded-lg flex items-center justify-between">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary-container text-base">verified_user</span>
              <span class="text-xs text-on-surface font-medium">Anticheat Vanguard v10.8</span>
            </div>
            <span class="font-mono-tag text-[10px] text-primary-container font-bold bg-surface-container border border-primary-container/30 px-2 py-0.5 rounded">CHECKSUMS
              OK</span>
          </div>
        </section>
        <!-- Operational Referee Actions & Emergency Controls -->
        <section class="flex flex-col gap-space-sm mt-space-xs">
          <!-- Big Confirm & Launch Action Button (Kinetic Obsidian Vibrant Primary) -->
          <button class="w-full bg-primary-container hover:bg-[#ff7700] text-white font-headline text-sm font-bold py-3.5 px-space-md rounded-lg flex items-center justify-center gap-space-sm shadow-[0_4px_24px_rgba(255,94,0,0.35)] active:scale-[0.98] transition-all border border-orange-400/40" id="confirm-launch-btn">
            <span class="material-symbols-outlined text-2xl font-bold">sports_esports</span>
            <span class="tracking-wider uppercase">CONFIRMAR VETO Y LANZAR MAPA 1 (ASCENT)</span>
          </button>
          <!-- Referee Safety Tools Grid -->
          <div class="grid grid-cols-2 gap-space-sm">
            <button class="bg-surface-container border border-outline-variant hover:bg-surface-bright text-on-surface py-2.5 px-space-sm rounded-lg flex items-center justify-center gap-1.5 active:scale-95 transition-all shadow-sm group" id="tech-pause-btn">
              <span class="material-symbols-outlined text-base text-secondary group-hover:text-primary-container transition-colors">pause_circle</span>
              <span class="font-mono-tag text-[11px] font-bold uppercase tracking-wider">PAUSA TÉCNICA</span>
            </button>
            <button class="bg-surface-container border border-outline-variant hover:bg-surface-bright text-error py-2.5 px-space-sm rounded-lg flex items-center justify-center gap-1.5 active:scale-95 transition-all shadow-sm hover:border-error/50 id="report-incident-btn">
              <span class="material-symbols-outlined text-base text-error">flag</span>
              <span class="font-mono-tag text-[11px] font-bold uppercase tracking-wider">REPORTE INCIDENCIA</span>
            </button>
          </div>
        </section>
      </div>
    </div>
    <script>
      // Countdown Timer Micro-interaction
      let timeLeft = 18;
      const timerDisplay = document.getElementById('countdown-timer');
      const timerInterval = setInterval(() => {
        if (timeLeft > 0) {
          timeLeft--;
          const secs = timeLeft < 10 ? '0' + timeLeft : timeLeft;
          if (timerDisplay) {
            timerDisplay.textContent = '00:' + secs;
          }
        }
      }, 1000);

      // Extend 30s Referee Button
      const extendBtn = document.getElementById('extend-time-btn');
      if (extendBtn) {
        extendBtn.addEventListener('click', () => {
          timeLeft += 30;
          const secs = timeLeft < 10 ? '0' + timeLeft : timeLeft;
          if (timerDisplay) {
            timerDisplay.textContent = '00:' + secs;
          }
          extendBtn.classList.add('bg-primary-container', 'text-white');
          setTimeout(() => {
            extendBtn.classList.remove('bg-primary-container', 'text-white');
          }, 350);
        });
      }

      // Copy Lobby Code
      const copyBtn = document.getElementById('copy-btn');
      const copyBtnText = document.getElementById('copy-btn-text');
      const lobbyCode = document.getElementById('lobby-code');
      if (copyBtn && lobbyCode && copyBtnText) {
        copyBtn.addEventListener('click', () => {
          navigator.clipboard.writeText(lobbyCode.innerText).catch(() => { });
          copyBtnText.textContent = '¡COPIADO!';
          copyBtn.classList.add('text-primary-container', 'border-primary-container');
          setTimeout(() => {
            copyBtnText.textContent = 'COPIAR';
            copyBtn.classList.remove('text-primary-container', 'border-primary-container');
          }, 1800);
        });
      }

      // Referee Launch Confirmation Micro-interaction
      const launchBtn = document.getElementById('confirm-launch-btn');
      if (launchBtn) {
        launchBtn.addEventListener('click', () => {
          launchBtn.innerHTML = `
        <span class="material-symbols-outlined text-2xl animate-spin">sync</span>
        <span class="tracking-wide uppercase">INICIALIZANDO SERVIDOR ASCENT...</span>
      `;
          launchBtn.classList.remove('bg-primary-container');
          launchBtn.classList.add('bg-emerald-600', 'text-white', 'shadow-[0_4px_24px_rgba(16,185,129,0.4)]');
          setTimeout(() => {
            launchBtn.innerHTML = `
          <span class="material-symbols-outlined text-2xl">check_circle</span>
          <span class="tracking-wide uppercase">SALA EN VIVO • OBSERVER CONECTADO</span>
        `;
          }, 1500);
        });
      }

      // Tech pause modal simulation
      const pauseBtn = document.getElementById('tech-pause-btn');
      if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
          pauseBtn.classList.toggle('text-secondary-fixed');
          if (pauseBtn.innerText.includes('REANUDAR')) {
            pauseBtn.innerHTML = `<span class="material-symbols-outlined text-base text-secondary">pause_circle</span><span class="font-mono-tag text-[11px] font-bold uppercase tracking-wider">PAUSA TÉCNICA</span>`;
          } else {
            pauseBtn.innerHTML = `<span class="material-symbols-outlined text-base text-primary-container">play_arrow</span><span class="font-mono-tag text-[11px] font-bold uppercase text-primary-container tracking-wider">REANUDAR TIMER</span>`;
          }
        });
      }
    </script>
  </main>
  <nav class="fixed bottom-0 w-full z-50 pb-safe bg-surface-container-lowest/95 backdrop-blur-xl border-t border-outline-variant/70 shadow-[0_-4px_24px_rgba(0,0,0,0.7)]">
    <div class="flex justify-around items-center h-16 px-space-xs">
      <a class="relative flex flex-col items-center justify-center w-16 h-14 text-zinc-400 hover:text-on-surface transition-colors" data-path="inscripciones" href="./Inscribirse%20a%20un%20torneo.html.html">
        <span class="material-symbols-outlined text-2xl">group_add</span>
        <span class="font-mono-tag text-[10px] uppercase tracking-tight">Inscrip.</span>
        <span class="absolute top-1 right-2 px-1 py-0.2 bg-primary-container text-white font-mono-tag text-[9px] rounded-full font-bold shadow-[0_0_8px_#ff5e00]">12</span></a>
        <a class="relative flex flex-col items-center justify-center w-16 h-14 text-primary-container transition-colors" data-path="brackets" href="./generar_enfrentamientos%20_y_llaves.html.html">
        <span class="material-symbols-outlined text-2xl text-primary-container drop-shadow-[0_0_6px_rgba(255,94,0,0.5)]">account_tree</span>
        <span class="font-mono-tag text-[10px] uppercase font-bold tracking-tight text-primary-container">Brackets</span><span class="absolute bottom-1 w-6 h-0.5 bg-primary-container rounded-full shadow-[0_0_6px_#ff5e00]"></span></a>
        <a class="flex flex-col items-center justify-center w-16 h-14 text-zinc-400 hover:text-on-surface transition-colors"data-path="horarios" href="./horarios.html.html">
        <span class="material-symbols-outlined text-2xl">schedule</span>
        <span class="font-mono-tag text-[10px] uppercase tracking-tight">Horarios</span></a>
        <a class="flex flex-col items-center justify-center w-16 h-14 text-zinc-400 hover:text-on-surface transition-colors" data-path="torneo" href="./Consultar%20torneos.html.html">
        <span class="material-symbols-outlined text-2xl">settings_input_component</span>
          <span class="font-mono-tag text-[10px] uppercase tracking-tight">Torneo</span></a>
        </div>
  </nav>

</body>

</html>