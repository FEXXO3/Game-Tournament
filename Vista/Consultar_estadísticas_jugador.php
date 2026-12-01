<!DOCTYPE html>

<html class="dark" lang="es">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"
    name="viewport" />
  <meta content="mobile_tab" name="shell-type" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&amp;family=Space+Grotesk:wght@400;600;700&amp;display=swap"
    rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries">
  </script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "on-tertiary-fixed-variant": "#5e4200",
            "surface-bright": "#38393e",
            "outline": "#ab897d",
            "secondary": "#d3fbff",
            "on-error-container": "#ffdad6",
            "on-background": "#e3e1e9",
            "on-secondary-fixed-variant": "#004f54",
            "surface-variant": "#34343a",
            "primary-container": "#ff5e00",
            "outline-variant": "#5b4137",
            "on-primary": "#5a1c00",
            "surface-container-low": "#1a1b20",
            "surface-container": "#1e1f25",
            "tertiary-fixed": "#ffdea8",
            "primary-fixed-dim": "#ffb599",
            "on-tertiary": "#412d00",
            "surface-container-high": "#292a2f",
            "primary-fixed": "#ffdbce",
            "secondary-fixed-dim": "#00dbe9",
            "surface-tint": "#ffb599",
            "tertiary-container": "#c08a00",
            "inverse-primary": "#a63b00",
            "error-container": "#93000a",
            "on-surface-variant": "#a3a5ad",
            "surface": "#121318",
            "on-secondary-fixed": "#002022",
            "surface-dim": "#121318",
            "inverse-on-surface": "#2f3036",
            "inverse-surface": "#e3e1e9",
            "on-secondary-container": "#00686f",
            "on-error": "#690005",
            "on-primary-fixed-variant": "#7f2b00",
            "background": "#121318",
            "on-secondary": "#00363a",
            "on-surface": "#e3e1e9",
            "on-tertiary-container": "#3c2900",
            "on-primary-fixed": "#370e00",
            "tertiary-fixed-dim": "#ffba20",
            "tertiary": "#ffba20",
            "error": "#ff6b6b",
            "on-tertiary-fixed": "#271900",
            "surface-container-highest": "#34343a",
            "on-primary-container": "#531900",
            "secondary-fixed": "#7df4ff",
            "primary": "#ff5e00",
            "surface-container-lowest": "#0d0e13",
            "secondary-container": "#00eefc"
          },
          "borderRadius": {
            "DEFAULT": "0.125rem",
            "lg": "0.25rem",
            "xl": "0.5rem",
            "full": "0.75rem"
          },
          "spacing": {
            "space-lg": "1.5rem",
            "space-xl": "2.5rem",
            "space-xs": "0.25rem",
            "margin-mobile": "1rem",
            "space-sm": "0.5rem",
            "gutter-mobile": "0.75rem",
            "space-md": "1rem",
            "gutter": "1.5rem",
            "margin": "2rem"
          },
          "fontFamily": {
            "headline-xl-mobile": ["Space Grotesk"],
            "headline-lg-mobile": ["Space Grotesk"],
            "body-sm": ["Space Grotesk"],
            "telemetry-num": ["JetBrains Mono"],
            "headline-lg": ["Space Grotesk"],
            "headline-xl": ["Space Grotesk"],
            "label-lg": ["JetBrains Mono"],
            "body-md": ["Space Grotesk"],
            "label-md": ["JetBrains Mono"],
            "headline-md": ["Space Grotesk"],
            "body-lg": ["Space Grotesk"],
            "label-sm": ["JetBrains Mono"],
            "headline-sm": ["Space Grotesk"]
          },
          "fontSize": {
            "headline-xl-mobile": ["32px", {lineHeight: "40px", fontWeight: "700"}],
            "headline-lg-mobile": ["26px", {lineHeight: "34px", fontWeight: "700"}],
            "body-sm": ["13px", {lineHeight: "18px", fontWeight: "400"}],
            "telemetry-num": ["28px", {lineHeight: "32px", fontWeight: "700"}],
            "headline-lg": ["36px", {lineHeight: "44px", fontWeight: "700"}],
            "headline-xl": ["48px", {lineHeight: "56px", fontWeight: "700"}],
            "label-lg": ["14px", {lineHeight: "18px", fontWeight: "600"}],
            "body-md": ["15px", {lineHeight: "22px", fontWeight: "400"}],
            "label-md": ["12px", {lineHeight: "16px", fontWeight: "500"}],
            "headline-md": ["24px", {lineHeight: "32px", fontWeight: "600"}],
            "body-lg": ["18px", {lineHeight: "26px", fontWeight: "400"}],
            "label-sm": ["10px", {lineHeight: "14px", fontWeight: "500"}],
            "headline-sm": ["20px", {lineHeight: "28px", fontWeight: "600"}]
          }
        }
      }
    };
  </script>
  <style>
    @layer base {

      html,
      body {
        width: 100%;
        margin: 0;
        padding: 0;
        background-color: #121318;
      }

      body {
        overscroll-behavior-y: none;
        -webkit-tap-highlight-color: transparent;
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
  <style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
</head>

<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col">
  <?php include 'barra.html'; ?> 
  <header class="fixed top-0 w-full z-50 pt-safe bg-[#0d0e13]/90 backdrop-blur-xl border-b border-[#292a30] shadow-[0_2px_12px_rgba(0,0,0,0.6)]">
    <div class="h-16 px-gutter-mobile flex items-center justify-between">
      <div class="flex items-center gap-space-sm min-w-0">
        <img alt="GameTournament Logo"src="https://lh3.googleusercontent.com/aida/AEtjO1V7DShShH3wL1jJceXJtzzeY0TwSuXpiyykafd5kuMjftaKwDP6P5jCZiNfe4myYnj51hkpDG1zqkEMrYxTzgnenTSHEskj3NHqpnV6PUvUhT_HAqaiRUw3XhrtNb5r9wQP9O6KQE4uTz1xSuDdb2BPhQf938O_UDOXmkMVWg1d_Yh7tD-L9HV2xwvwS7Maqgk__QUAKA9oytIjLwKjDMPn2GgIhKM2oNClvIcqLpsP" /
            class="font-label-sm text-label-sm text-[#a3a5ad] uppercase tracking-widest truncate">GameTournament
          </span>
          <h1 class="font-headline-sm text-headline-sm text-[#ff5e00] uppercase tracking-tight truncate leading-none font-bold">
            Estadísticas
          </h1>
        </div>
      </div>
      <div class="flex items-center gap-space-xs flex-shrink-0">
        <button aria-label="Notificaciones" class="w-11 h-11 flex items-center justify-center rounded-lg text-[#a3a5ad] hover:text-[#ff5e00] hover:bg-surface-container-high transition-colors" type="button">
          <span class="material-symbols-outlined text-[22px]">notifications
          </span>
        </button>
        <button aria-label="Perfil de jugador" class="w-11 h-11 flex items-center justify-center" type="button">
          <img alt="Profile" class="w-8 h-8 rounded-full object-cover ring-2 ring-[#ff5e00]"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA66Q_DTHhRP4ZgIskfvddKbnbXFpcFXZx3liRkmi7shJS37HaJa-b_K7rFjWI0xrl79uVOFy2lO31x7dqamYngzt2BEhg8Ta0LJTzgUteGrc00ImrCFPDIktPadcsas3AZdcpSlq5VsPlmsWE38RYWPU1Z8ky5z2BKRH8hupXtN_uxH3i6bPPLGJzYL6Zgy2LdpfjhWBUyZBbcBXKmrHFtJTXpBXbnBvJsQVHjXck" />
          </button>
      </div>
    </div>
  </header>
  <main class="flex-1 flex flex-col relative w-full pt-16 pb-20 bg-surface px-margin-mobile">
    <div class="flex flex-col w-full pb-6 space-y-space-md">
      <!-- Context Telemetry Ticker -->
      <div class="w-full bg-[#0d0e13] px-space-md py-space-xs rounded-lg flex items-center justify-between border border-[#292a30]">
        <div class="flex items-center gap-space-xs min-w-0">
          <span class="w-2 h-2 rounded-full bg-[#ff5e00] animate-pulse flex-shrink-0">
          </span>
          <span class="font-label-sm text-label-sm text-[#a3a5ad] uppercase tracking-wider truncate">TEMPORADA 4 • VALORANT
            CHAMPIONS / APEX MASTERS
          </span>
        </div>
        <div class="flex items-center gap-1 flex-shrink-0 bg-surface-container-high px-space-xs py-0.5 rounded border border-[#34363f]">
          <span class="material-symbols-outlined text-[14px] text-[#00ff87]">verified
          </span>
          <span class="font-label-sm text-label-sm text-white">VLR-PRO TIER 1
          </span>
        </div>
      </div>
      <!-- Search & Tactical Filters Bar -->
      <div class="flex flex-col w-full space-y-space-xs">
        <div class="relative w-full flex items-center">
          <span class="material-symbols-outlined absolute left-3 text-[#a3a5ad] text-[20px] pointer-events-none">search
          </span>
          <input class="w-full bg-surface-container-low border border-[#292a30] pl-10 pr-10 py-2.5 rounded-lg font-body-md text-body-md text-white placeholder:text-[#6a6d77] focus:outline-none focus:border-[#ff5e00] focus:bg-surface-container-high transition-colors"
            id="player-search" placeholder="Buscar jugador, ID de Riot o equipo..." type="text"
            value='Alex "ViperX" Chen #07' />
          <button aria-label="Limpiar búsqueda" class="absolute right-2.5 w-7 h-7 flex items-center justify-center rounded text-[#a3a5ad] hover:text-[#ff5e00] hover:bg-surface-variant transition-colors" id="clear-search-btn" type="button">
            <span class="material-symbols-outlined text-[18px]">close
            </span>
          </button>
        </div>
        <!-- Filter Badges Carousel (Touch Optimized) -->
        <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar py-1">
          <button class="px-space-sm py-1 rounded bg-[#ff5e00] hover:bg-[#ff701a] text-black font-bold font-label-md text-label-md flex items-center gap-1 flex-shrink-0 shadow-[0_0_14px_rgba(255,94,0,0.45)] transition-colors">
            <span class="material-symbols-outlined text-[14px]">crisis_alert
            </span>
            <span class="">Duelista
            </span>
          </button>
          <button class="px-space-sm py-1 rounded bg-surface-container-high text-white hover:bg-surface-bright border border-[#292a30] font-label-md text-label-md flex-shrink-0 transition-colors">Iniciador
          </button>
          <button class="px-space-sm py-1 rounded bg-surface-container-high text-white hover:bg-surface-bright border border-[#292a30] font-label-md text-label-md flex-shrink-0 flex items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-[13px] text-[#00ff87]">verified_user
            </span>Tier 1
            Pro
          </button>
          <button class="px-space-sm py-1 rounded bg-surface-container-high text-[#ff5e00] border border-[#ff5e00]/30 font-label-md text-label-md flex-shrink-0 flex items-center gap-1 transition-colors">
            <span class="material-symbols-outlined text-[13px]">bolt
            </span>K/D &gt; 1.5
          </button>
          <button class="px-space-sm py-1 rounded bg-surface-container text-[#a3a5ad] hover:text-white border border-[#292a30] font-label-md text-label-md flex-shrink-0 transition-colors">+
            Filtros
          </button>
        </div>
      </div>
      <!-- Player Hero Card Bento -->
      <div class="w-full bg-[#1a1b20] rounded-xl p-space-md relative overflow-hidden border border-[#292a30] shadow-lg">
        <div class="absolute -top-12 -right-12 w-48 h-48 bg-[#ff5e00]/15 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="absolute -bottom-10 -left-10 w-44 h-44 bg-[#ff5e00]/10 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="relative z-10 flex flex-col space-y-space-md">
          <div class="flex items-center justify-between gap-space-xs flex-wrap">
            <div class="flex items-center gap-space-xs">
              <span class="bg-[#0d0e13] border border-[#34363f] text-[#ff5e00] font-label-sm text-label-sm px-2 py-0.5 rounded tracking-widest uppercase font-bold">[CYBER-NINJAS]
              </span>
              <span class="bg-[#ff5e00]/15 border border-[#ff5e00]/50 text-[#ff5e00] font-label-sm text-label-sm px-2 py-0.5 rounded uppercase flex items-center gap-1 font-bold">
                <span class="material-symbols-outlined text-[13px]">star
                </span>MVP FASE REGULAR
              </span>
            </div>
            <div class="flex items-center gap-1.5 bg-[#00ff87]/15 border border-[#00ff87]/30 px-2 py-0.5 rounded">
              <span class="w-2 h-2 rounded-full bg-[#00ff87] animate-ping">
              </span>
              <span class="font-label-sm text-label-sm text-[#00ff87] font-bold uppercase tracking-wider">EN PARTIDA
              </span>
            </div>
          </div>
          <div class="flex items-center gap-space-md">
            <div class="relative flex-shrink-0">
              <div class="w-20 h-20 rounded-xl overflow-hidden bg-[#0d0e13] ring-1 ring-[#ff5e00]/50 shadow-md">
                <img alt="Alex ViperX Chen" class="w-full h-full object-cover" data-alt="Professional esports player named ViperX wearing an ultra-sleek matte black and cyan team jersey with illuminated cybernetic patterns, high-end RGB pro gaming headset with neon cyan ambient lights, sharp confident expression, tournament stage lighting with volumetric haze in deep navy and purple glow."
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBnva0CizEjywSvZsk-VZkw9XEZPI-wJQ1B8lB0Ej5t5oVNvudfSISAfmvlFEcvikultxWlHUUdiw7SyedxeTvfYFf6Q_dcJ--Pol7zcq1maHNjGdUtcI2XBxrHHWGdcM1lkUmdjAVkU_OcXiZCAvfMYT_GZ5Ere0cAX871F8koQ52eKoTpwhFbIwle8FFLwvkatm0W4bYnNxaPr709bHo_gXCqo46B1IA9ToW1Blo" /> 
              </div>
              <span class="absolute -bottom-2 -right-1.5 bg-[#ff5e00] text-black font-bold font-label-sm text-label-sm px-1.5 py-0.5 rounded shadow">#07
              </span>
            </div>
            <div class="flex flex-col min-w-0">
              <div class="flex items-center gap-1.5">
                <h2 class="font-headline-sm text-headline-sm text-white uppercase tracking-tight truncate font-bold">
                  ALEX "VIPERX" CHEN
                </h2>
              </div>
              <p class="font-body-sm text-body-sm text-[#a3a5ad] mt-0.5">Duelista Principal • 21 años
              </p>
              <div class="flex items-center gap-1.5 mt-1.5 text-on-surface font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[15px] text-[#ff5e00]">sports_esports
                </span>
                <span class="text-[#a3a5ad]">Favoritos:
                </span>
                <span class="text-white font-semibold">Jett / Reyna
                </span>
              </div>
            </div>
          </div>
          <div class="pt-space-xs flex items-center justify-between bg-[#121318] p-2.5 rounded-lg border border-[#292a30]">
            <div class="flex items-center gap-2">
              <div class="w-6 h-6 rounded bg-[#ff5e00]/20 flex items-center justify-center text-[#ff5e00]">
                <span class="material-symbols-outlined text-[16px]">military_tech
                </span>
              </div>
              <span class="font-label-md text-label-md text-white">Rango Competitivo:
              </span>
            </div>
            <div class="flex items-center gap-1.5 font-label-md text-label-md text-[#ff5e00]">
              <span class="material-symbols-outlined text-[16px] text-[#ff5e00]">workspace_premium
              </span>
              <span class="uppercase tracking-wide font-bold text-white">Radiant (740 RR)
              </span>
            </div>
          </div>
        </div>
      </div>
      <!-- KPI Stats Grid (2x2) -->
      <div class="grid grid-cols-2 gap-space-xs w-full">
        <div class="bg-[#1a1b20] p-space-sm rounded-lg flex flex-col justify-between shadow-sm border border-[#292a30]">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-[#a3a5ad] uppercase">K/D/A Ratio
            </span>
            <div class="w-6 h-6 rounded bg-[#ff5e00]/15 flex items-center justify-center text-[#ff5e00]">
              <span class="material-symbols-outlined text-[15px]">file_download_done
              </span>
            </div>
          </div>
          <div class="my-1.5">
            <span class="font-telemetry-num text-telemetry-num text-[#ff5e00] tracking-tight font-bold">3.42
            </span>
          </div>
          <div class="flex items-center gap-1 text-[#00ff87] font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[13px]">trending_up
            </span>
            <span class="">+0.8 vs media liga
            </span>
          </div>
        </div>
        <div class="bg-[#1a1b20] p-space-sm rounded-lg flex flex-col justify-between shadow-sm border border-[#292a30]">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-[#a3a5ad] uppercase">Kills / Match
            </span>
            <div class="w-6 h-6 rounded bg-[#00ff87]/15 flex items-center justify-center text-[#00ff87]">
              <span class="material-symbols-outlined text-[15px]">skull
              </span>
            </div>
          </div>
          <div class="my-1.5">
            <span class="font-telemetry-num text-telemetry-num text-white tracking-tight font-bold">24.6
            </span>
          </div>
          <div class="flex items-center gap-1 text-[#a3a5ad] font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[13px] text-[#00ff87]">adjust
            </span>
            <span class="">Headshots:
              42%
            </span>
          </div>
        </div>
        <div class="bg-[#1a1b20] p-space-sm rounded-lg flex flex-col justify-between shadow-sm border border-[#292a30]">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-[#a3a5ad] uppercase">Daño Prom. ADR
            </span>
            <div class="w-6 h-6 rounded bg-[#ff5e00]/15 flex items-center justify-center text-[#ff5e00]">
              <span class="material-symbols-outlined text-[15px]">swords
              </span>
            </div>
          </div>
          <div class="my-1.5">
            <span class="font-telemetry-num text-telemetry-num text-white tracking-tight font-bold">178.4
            </span>
          </div>
          <div class="flex items-center gap-1 text-[#a3a5ad] font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[13px] text-[#ff5e00]">local_fire_department
            </span>
            <span class="">Top 1% de Europa
            </span>
          </div>
        </div>
        <div class="bg-[#1a1b20] p-space-sm rounded-lg flex flex-col justify-between shadow-sm border border-[#292a30]">
          <div class="flex items-center justify-between">
            <span class="font-label-sm text-label-sm text-[#a3a5ad] uppercase">Win Rate VLR
            </span>
            <div class="w-6 h-6 rounded bg-[#00ff87]/15 flex items-center justify-center text-[#00ff87]">
              <span class="material-symbols-outlined text-[15px]">trophy
              </span>
            </div>
          </div>
          <div class="my-1.5">
            <span class="font-telemetry-num text-telemetry-num text-[#00ff87] tracking-tight font-bold">78.5%
            </span>
          </div>
          <div class="flex items-center gap-1 text-[#a3a5ad] font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[13px] text-[#00ff87]">shield
            </span>
            <span class="">32W - 9L
              Oficiales
            </span>
          </div>
        </div>
      </div>
      <!-- Performance Radar & Skill Metrics Card -->
      <div class="w-full bg-[#1a1b20] rounded-xl p-space-md shadow-md flex flex-col space-y-space-md border border-[#292a30]">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[#ff5e00] text-[20px]">radar
            </span>
            <h3 class="font-headline-sm text-headline-sm text-white uppercase tracking-tight font-bold">Habilidad &amp;
              Radar Táctico
            </h3>
          </div>
          <div class="flex items-center gap-1 bg-[#0d0e13] px-2.5 py-1 rounded-md border border-[#ff5e00]/40">
            <span class="font-label-sm text-label-sm text-[#a3a5ad]">OVERALL
            </span>
            <span class="font-headline-sm text-headline-sm text-[#ff5e00] font-bold leading-none">93
            </span>
          </div>
        </div>
        <div class="w-full flex flex-col items-center justify-center py-2 relative">
          <div class="relative w-64 h-64 flex items-center justify-center">
            <svg class="w-full h-full overflow-visible"
              viewbox="0 0 200 200">
              <defs>
                <lineargradient id="kineticRadarGrad" x1="0%" x2="100%" y1="0%" y2="100%">
                  <stop offset="0%" stop-color="#ff5e00" stop-opacity="0.45">
                  </stop>
                  <stop offset="100%" stop-color="#00ff87" stop-opacity="0.25">
                  </stop>
                </lineargradient>
                <filter height="140%" id="kineticGlow" width="140%" x="-20%" y="-20%">
                  <fegaussianblur result="blur" stddeviation="3">
                  </fegaussianblur>
                  <fecomposite in="SourceGraphic" in2="blur" operator="over">
                  </fecomposite>
                </filter>
              </defs>
              <polygon fill="none" points="100,20 176,75 147,164 53,164 24,75" stroke="#292a30" stroke-dasharray="2 3"
                stroke-width="1">
              </polygon>
              <polygon fill="none" points="100,45 153,84 133,145 67,145 47,84" stroke="#292a30" stroke-width="1">
              </polygon>
              <polygon fill="none" points="100,70 130,92 118,128 82,128 70,92" stroke="#292a30" stroke-dasharray="1 2"
                stroke-width="1">
              </polygon>
              <line stroke="#292a30" stroke-width="1" x1="100" x2="100" y1="100" y2="20">
              </line>
              <line stroke="#292a30" stroke-width="1" x1="100" x2="176" y1="100" y2="75">
              </line>
              <line stroke="#292a30" stroke-width="1" x1="100" x2="147" y1="100" y2="164">
              </line>
              <line stroke="#292a30" stroke-width="1" x1="100" x2="53" y1="100" y2="164">
              </line>
              <line stroke="#292a30" stroke-width="1" x1="100" x2="24" y1="100" y2="75">
              </line>
              <polygon fill="url(#kineticRadarGrad)" filter="url(#kineticGlow)"
                points="100,24 170,77 143,158 63,151 36,79" stroke="#ff5e00" stroke-width="2.5">
              </polygon>
              <circle cx="100" cy="24" fill="#ff5e00" r="3.5">
              </circle>
              <circle cx="170" cy="77" fill="#00ff87" r="3.5">
              </circle>
              <circle cx="143" cy="158" fill="#ff701a" r="3.5">
              </circle>
              <circle cx="63" cy="151" fill="#00ff87" r="3.5">
              </circle>
              <circle cx="36" cy="79" fill="#ff5e00" r="3.5">
              </circle>
              <text fill="#ff5e00" font-family="JetBrains Mono"
                font-size="9" font-weight="700" text-anchor="middle" x="100" y="12">AIM 95
              </text>
              <text fill="#00ff87"
                font-family="JetBrains Mono" font-size="8.5" text-anchor="start" x="184" y="78">REF 92
              </text>
              <text fill="#ff701a" font-family="JetBrains Mono" font-size="8.5" text-anchor="start" x="150" y="178">CLUTCH
                91
              </text>
              <text fill="#e3e1e9" font-family="JetBrains Mono" font-size="8.5" text-anchor="end" x="50"
                y="178">UTIL 79
              </text>
              <text fill="#ff5e00" font-family="JetBrains Mono" font-size="8.5"
                text-anchor="end" x="16" y="78">TACT 84
              </text>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
              <div class="w-12 h-12 rounded-full bg-[#0d0e13]/90 border border-[#ff5e00]/50 backdrop-blur-sm flex items-center justify-center">
                <span class="font-label-sm text-label-sm text-[#ff5e00] font-bold">VLR
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-col space-y-space-sm pt-2">
          <div class="flex flex-col space-y-1">
            <div class="flex items-center justify-between">
              <span class="font-label-md text-label-md text-white flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px] text-[#ff5e00]">crisis_alert
                </span>Precisión
                Headshot
              </span>
              <span class="font-label-md text-label-md text-[#ff5e00] font-bold">42%
              </span>
            </div>
            <div class="w-full h-2 rounded bg-[#0d0e13] overflow-hidden flex border border-[#292a30]">
              <div class="h-full bg-[#ff5e00] rounded" style="width: 42%;">
              </div>
            </div>
          </div>
          <div class="flex flex-col space-y-1">
            <div class="flex items-center justify-between">
              <span class="font-label-md text-label-md text-white flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px] text-[#00ff87]">flash_on
                </span>Primeras Sangres (First
                Bloods)
              </span>
              <span class="font-label-md text-label-md text-[#00ff87] font-bold">68%
              </span>
            </div>
            <div class="w-full h-2 rounded bg-[#0d0e13] overflow-hidden flex border border-[#292a30]">
              <div class="h-full bg-[#00ff87] rounded" style="width: 68%;">
              </div>
            </div>
          </div>
          <div class="flex flex-col space-y-1">
            <div class="flex items-center justify-between">
              <span class="font-label-md text-label-md text-white flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px] text-[#ff701a]">favorite
                </span>Supervivencia por
                Ronda
              </span>
              <span class="font-label-md text-label-md text-[#ff701a] font-bold">74%
              </span>
            </div>
            <div class="w-full h-2 rounded bg-[#0d0e13] overflow-hidden flex border border-[#292a30]">
              <div class="h-full bg-[#ff701a] rounded" style="width: 74%;">
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Performance Trend Curve (Rating últimos 5 juegos) -->
      <div class="w-full bg-[#1a1b20] rounded-xl p-space-md shadow-md flex flex-col space-y-space-xs border border-[#292a30]">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-[#ff5e00]">show_chart
            </span>
            <h4 class="font-headline-sm text-headline-sm text-white uppercase font-bold">Curva de Rating (5 Juegos)
            </h4>
          </div>
          <span class="font-label-sm text-label-sm text-[#00ff87] flex items-center gap-0.5 font-bold">
            <span class="material-symbols-outlined text-[13px]">arrow_upward
            </span> +0.24 Prom
          </span>
        </div>
        <div class="w-full h-24 pt-2">
          <svg class="w-full h-full overflow-visible" preserveaspectratio="none"
            viewbox="0 0 320 80">
            <defs>
              <lineargradient id="ratingAreaGrad" x1="0%" x2="0%" y1="0%" y2="1">
                <stop offset="0%" stop-color="#ff5e00" stop-opacity="0.35">
                </stop>
                <stop offset="100%" stop-color="#ff5e00" stop-opacity="0.0">
                </stop>
              </lineargradient>
            </defs>
            <line stroke="#292a30" stroke-dasharray="3 3" stroke-width="1" x1="0" x2="320" y1="20" y2="20">
            </line>
            <line stroke="#292a30" stroke-dasharray="3 3" stroke-width="1" x1="0" x2="320" y1="50" y2="50">
            </line>
            <path d="M 0 52 L 75 42 L 150 20 L 225 50 L 300 24 L 300 80 L 0 80 Z" fill="url(#ratingAreaGrad)">
            </path>
            <polyline fill="none" points="0,52 75,42 150,20 225,50 300,24" stroke="#ff5e00" stroke-linecap="round"
              stroke-linejoin="round" stroke-width="2.5">
            </polyline>
            <circle cx="0" cy="52" fill="#ff5e00" r="3.5">
            </circle>
            <circle cx="75" cy="42" fill="#ff5e00" r="3.5">
            </circle>
            <circle cx="150" cy="20" fill="#00ff87" r="4.5">
            </circle>
            <circle cx="225" cy="50" fill="#ff701a" r="3.5">
            </circle>
            <circle cx="300" cy="24" fill="#00ff87" r="4.5">
            </circle>
            <text fill="#00ff87" font-family="JetBrains Mono"
              font-size="8.5" font-weight="700" text-anchor="middle" x="150" y="12">1.45 MVP
            </text>
            <text fill="#e3e1e9"
              font-family="JetBrains Mono" font-size="8.5" text-anchor="middle" x="225" y="65">1.22
            </text>
            <text fill="#ff5e00" font-family="JetBrains Mono" font-size="8.5" font-weight="700" text-anchor="end" x="300"
              y="16">1.38
            </text>
          </svg></div>
        <div class="flex items-center justify-between font-label-sm text-label-sm text-[#a3a5ad] pt-1">
          <span class="">M-05 (Bind)
          </span>
          <span class="">M-06 (Lotus)
          </span>
          <span class="text-[#ff5e00] font-bold">M-07
            (Ascent)
          </span>
          <span class="">M-08 (Haven)
          </span>
          <span class="text-white font-bold">M-09 (Split)
          </span>
        </div>
      </div>
      <!-- Recent Matches Section -->
      <div class="w-full flex flex-col space-y-space-sm">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-[#ff5e00]">history
            </span>
            <h3 class="font-headline-sm text-headline-sm text-white uppercase font-bold">Últimas Partidas Oficiales
            </h3>
          </div>
          <button class="font-label-md text-label-md text-[#ff5e00] hover:underline transition-colors font-semibold">Ver Todas
            (28)
          </button>
        </div>
        <div class="w-full bg-[#1a1b20] rounded-xl p-space-md shadow-sm flex flex-col space-y-2 hover:bg-[#22232a] transition-all border border-[#292a30]">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="px-2 py-0.5 rounded bg-[#00ff87]/15 border border-[#00ff87]/30 text-[#00ff87] font-label-sm text-label-sm font-bold uppercase tracking-wider">VICTORIA
              </span>
              <span class="font-label-sm text-label-sm text-[#a3a5ad]">Mapa: Ascent 
              </span>
            </div>
            <span class="font-label-sm text-label-sm text-[#a3a5ad]">Hace 2 días
            </span>
          </div>
          <div class="flex items-center justify-between py-1">
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-7 h-7 rounded bg-[#ff5e00]/20 flex items-center justify-center text-[#ff5e00] font-label-md text-label-md font-bold flex-shrink-0">
                CN
              </div>
              <span class="font-headline-sm text-headline-sm text-white font-semibold truncate">Cyber-Ninjas
              </span>
            </div>
            <div class="flex items-center gap-2 font-telemetry-num text-telemetry-num flex-shrink-0">
              <span class="text-[#ff5e00] font-bold">13
              </span>
              <span class="text-[#a3a5ad] text-[18px]">-
              </span>
              <span
                class="text-[#a3a5ad]">9
              </span>
            </div>
            <div class="flex items-center gap-2.5 min-w-0 justify-end">
              <span class="font-body-md text-body-md text-[#a3a5ad] truncate">Neon Wolves
              </span>
              <div class="w-7 h-7 rounded bg-[#292a30] flex items-center justify-center text-[#a3a5ad] font-label-md text-label-md font-bold flex-shrink-0">
                NW
              </div>
            </div>
          </div>
          <div class="flex items-center justify-between pt-1 bg-[#0d0e13] p-2 rounded-lg border border-[#292a30] flex-wrap gap-1">
            <div class="flex items-center gap-1.5 text-[#ff5e00] font-label-sm text-label-sm font-bold">
              <span class="material-symbols-outlined text-[15px]">military_tech
              </span>
              <span class="">MVP MATCH
              </span>
            </div>
            <div class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface">
              <span class="text-white font-semibold">31 Kills
              </span>
              <span class="text-[#34363f]">•
              </span>
              <span class="">8
                Asist
              </span>
              <span class="text-[#34363f]">•
              </span>
              <span class="text-[#00ff87] font-bold">Rating
                1.45
              </span>
            </div>
          </div>
        </div>
        <div class="w-full bg-[#1a1b20] rounded-xl p-space-md shadow-sm flex flex-col space-y-2 hover:bg-[#22232a] transition-all border border-[#292a30]">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="px-2 py-0.5 rounded bg-error-container/40 border border-[#ff6b6b]/30 text-error font-label-sm text-label-sm font-bold uppercase tracking-wider">DERROTA
              </span>
              <span class="font-label-sm text-label-sm text-[#a3a5ad]">Mapa: Haven
              </span>
            </div>
            <span class="font-label-sm text-label-sm text-[#a3a5ad]">Hace 5 días
            </span>
          </div>
          <div class="flex items-center justify-between py-1">
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-7 h-7 rounded bg-[#ff5e00]/20 flex items-center justify-center text-[#ff5e00] font-label-md text-label-md font-bold flex-shrink-0">
                CN
              </div>
              <span class="font-headline-sm text-headline-sm text-white font-semibold truncate">Cyber-Ninjas
              </span>
            </div>
            <div class="flex items-center gap-2 font-telemetry-num text-telemetry-num flex-shrink-0">
              <span class="text-white">11
              </span>
              <span class="text-[#a3a5ad] text-[18px]">-
              </span>
              <span class="text-error font-bold">13
              </span>
            </div>
            <div class="flex items-center gap-2.5 min-w-0 justify-end">
              <span class="font-body-md text-body-md text-[#a3a5ad] truncate">Apex Void
              </span>
              <div class="w-7 h-7 rounded bg-[#292a30] flex items-center justify-center text-[#a3a5ad] font-label-md text-label-md font-bold flex-shrink-0">
                AV
              </div>
            </div>
          </div>
          <div class="flex items-center justify-between pt-1 bg-[#0d0e13] p-2 rounded-lg border border-[#292a30] flex-wrap gap-1">
            <div class="flex items-center gap-1.5 text-[#ff5e00] font-label-sm text-label-sm font-bold">
              <span class="material-symbols-outlined text-[15px]">electric_bolt
              </span>
              <span class="">Clutch 1v3
                Defusal
              </span>
            </div>
            <div class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface">
              <span class="text-white font-semibold">26 Kills
              </span>
              <span class="text-[#34363f]">•
              </span>
              <span class="text-white font-bold">Rating 1.22
              </span>
            </div>
          </div>
        </div>
        <div class="w-full bg-[#1a1b20] rounded-xl p-space-md shadow-sm flex flex-col space-y-2 hover:bg-[#22232a] transition-all border border-[#292a30]">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="px-2 py-0.5 rounded bg-[#00ff87]/15 border border-[#00ff87]/30 text-[#00ff87] font-label-sm text-label-sm font-bold uppercase tracking-wider">VICTORIA
              </span>
              <span class="font-label-sm text-label-sm text-[#a3a5ad]">Mapa: Split
              </span>
            </div>
            <span class="font-label-sm text-label-sm text-[#a3a5ad]">Hace 1 semana
            </span>
          </div>
          <div class="flex items-center justify-between py-1">
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-7 h-7 rounded bg-[#ff5e00]/20 flex items-center justify-center text-[#ff5e00] font-label-md text-label-md font-bold flex-shrink-0">
                CN
              </div>
              <span class="font-headline-sm text-headline-sm text-white font-semibold truncate">Cyber-Ninjas
              </span>
            </div>
            <div class="flex items-center gap-2 font-telemetry-num text-telemetry-num flex-shrink-0">
              <span class="text-[#ff5e00] font-bold">13
              </span>
              <span class="text-[#a3a5ad] text-[18px]">-
              </span>
              <span class="text-[#a3a5ad]">4
              </span>
            </div>
            <div class="flex items-center gap-2.5 min-w-0 justify-end">
              <span class="font-body-md text-body-md text-[#a3a5ad] truncate">Quantum Pulse
              </span>
              <div class="w-7 h-7 rounded bg-[#292a30] flex items-center justify-center text-[#a3a5ad] font-label-md text-label-md font-bold flex-shrink-0">
                QP
              </div>
            </div>
          </div>
          <div class="flex items-center justify-between pt-1 bg-[#0d0e13] p-2 rounded-lg border border-[#292a30] flex-wrap gap-1">
            <div class="flex items-center gap-1.5 text-[#ff5e00] font-label-sm text-label-sm font-bold">
              <span class="material-symbols-outlined text-[15px]">bloodtype
              </span>
              <span class="">First Blood x6
              </span>
            </div>
            <div class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface">
              <span class="text-white font-semibold">22 Kills
              </span>
              <span class="text-[#34363f]">•
              </span>
              <span class="text-[#00ff87] font-bold">Rating 1.38
              </span>
            </div>
          </div>
        </div>
      </div>
      <!-- Operational Actions & Telemetry Export CTA -->
      <div class="flex flex-col space-y-space-xs pt-space-xs w-full">
        <button class="w-full bg-[#ff5e00] text-black py-3 px-space-md rounded-lg font-headline-sm text-headline-sm uppercase tracking-wider font-bold flex items-center justify-center gap-2 shadow-[0_0_24px_rgba(255,94,0,0.5)] active:scale-[0.99] transition-transform hover:bg-[#ff701a]" id="export-pdf-btn" type="button">
          <span class="material-symbols-outlined text-[20px]">download
          </span>
          <span class="">Exportar Reporte de Telemetría (PDF)
          </span>
        </button>
        <div class="grid grid-cols-2 gap-space-xs w-full">
          <button class="bg-[#1a1b20] hover:bg-[#22232a] text-white font-label-md text-label-md py-2.5 px-space-sm rounded-lg flex items-center justify-center gap-1.5 transition-colors border border-[#292a30]" type="button">
            <span class="material-symbols-outlined text-[17px] text-[#ff5e00]">sports_score
            </span>
            <span class="">Historial de Scrims
            </span>
          </button>
          <button class="bg-[#1a1b20] hover:bg-[#22232a] text-white font-label-md text-label-md py-2.5 px-space-sm rounded-lg flex items-center justify-center gap-1.5 transition-colors border border-[#292a30]" type="button">
            <span class="material-symbols-outlined text-[17px] text-[#00ff87]">compare_arrows
            </span>
            <span class="">Comparar con Rival
            </span>
          </button>
        </div>
      </div>
    </div>
    <script>
      // Simple interactive feedback for search clear and PDF report generation
      const clearBtn = document.getElementById('clear-search-btn');
      const searchInput = document.getElementById('player-search');
      const exportBtn = document.getElementById('export-pdf-btn');

      if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', () => {
          searchInput.value = '';
          searchInput.focus();
        });
      }

      if (exportBtn) {
        exportBtn.addEventListener('click', () => {
          const origText = exportBtn.innerHTML;
          exportBtn.innerHTML = `
        <span class="material-symbols-outlined text-[20px] animate-spin">sync</span>
        <span>Compilando Telemetría...</span>
      `;
          exportBtn.classList.add('opacity-90');

          setTimeout(() => {
            exportBtn.innerHTML = `
          <span class="material-symbols-outlined text-[20px]">check_circle</span>
          <span>¡Reporte ViperX Descargado!</span>
        `;
            setTimeout(() => {
              exportBtn.innerHTML = origText;
              exportBtn.classList.remove('opacity-90');
            }, 2200);
          }, 1000);
        });
      }
    </script>
  </main>
  <nav class="fixed bottom-0 w-full z-50 pb-safe bg-[#0d0e13]/95 backdrop-blur-xl border-t border-[#292a30] shadow-[0_-2px_14px_rgba(0,0,0,0.7)]"
    data-active-classes="text-primary-container font-semibold">
    <div class="flex justify-around items-center h-16 px-gutter-mobile">
      <a class="flex flex-col items-center justify-center gap-space-xs min-w-[72px] h-12 text-[#ff5e00] font-semibold transition-colors"
        data-path="estadisticas" href="./Consultar%20estad%C3%ADsticas%20de%20jugador.html.html">
        <span class="material-symbols-outlined text-[24px]">query_stats
        </span>
        <span class="font-label-sm text-label-sm uppercase tracking-wider font-bold">Estadísticas
        </span>
      </a>
      <a class="flex flex-col items-center justify-center gap-space-xs min-w-[72px] h-12 text-[#a3a5ad] hover:text-white transition-colors"
        data-path="usuarios" href="./Gestionar%20usuarios.html.html">
        <span class="material-symbols-outlined text-[24px]">group
        </span>
        <span class="font-label-sm text-label-sm uppercase tracking-wider">Usuarios
        </span>
      </a>
      <a class="flex flex-col items-center justify-center gap-space-xs min-w-[72px] h-12 text-[#a3a5ad] hover:text-white transition-colors"
        data-path="validacion" href="./Corregir%20datos%20y%20ver%20resumen.html.html">
        <span class="material-symbols-outlined text-[24px]">fact_check
        </span>
        <span class="font-label-sm text-label-sm uppercase tracking-wider">Validación
        </span>
      </a>
    </div>
  </nav>
</body>

</html>