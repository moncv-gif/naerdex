<?php
$pageTitle = $pageTitle ?? 'NAERDEX — Productos Farmacéuticos, Equipo Médico, Ortopedia y Veterinaria';
$pageDescription = $pageDescription ?? 'NAERDEX. Suministro de productos farmacéuticos, equipo médico y de laboratorio, ortopedia y productos veterinarios. Cotizaciones para mayoreo y menudeo.';
$currentPage = $currentPage ?? '';
$canonical = $canonical ?? 'https://naerdex.com/';
$ogImage = $ogImage ?? 'https://lh3.googleusercontent.com/aida/ALJJyrDYHXUi-Fm1EWjaL5wQBDLElA9A2OpJoB29Hkaw_zWrOTB0v5h2tM5Pg4hAD47i0uIFwXkQ-G303J3FzhA7iZLMl5VlMTLQtQAkTXtK_3bEoHy7TCUuG7oO3WUqnGuFbz6m4Ik6RUXNRfl0uqKuJgUmtrYL5nxblrzVzx4dGcpkXttIuk7EmXhQMNkzA7y7kjhqv-xMfeX_7BNjmDYuQ-Wk2IPcA0ylA40vqcmzY6JX_0SfxObfv6n-';
$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23002743'/%3E%3Cpath d='M32 16v32M16 32h32' stroke='white' stroke-width='5' stroke-linecap='round'/%3E%3Ccircle cx='45' cy='19' r='5' fill='%2399EFE5'/%3E%3C/svg%3E">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'mint-band': '#E8F4F1',
        'ice-band': '#EDF5FA',
        'success': '#0F766E',
        'warning': '#B45309',
        'light-primary': '#002743',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0A3D62',
        'light-on-primary-container': '#FFFFFF',
        'light-secondary': '#006A63',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#99EFE5',
        'light-on-secondary-container': '#004D47',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F6FAFD',
        'light-on-background': '#171C1F',
        'light-surface': '#F6FAFD',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F0F4F7',
        'light-surface-container': '#EAEEF1',
        'light-surface-container-high': '#E5E9EC',
        'light-on-surface': '#171C1F',
        'light-on-surface-variant': '#42474E',
        'light-outline': '#72777F',
        'light-outline-variant': '#C2C7CF',
      },
      borderRadius: {
        'sm': '8px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '24px',
        'xl': '32px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Instrument Serif"', 'sans-serif'],
        'headline': ['"Instrument Serif"', 'sans-serif'],
        'title': ['"Outfit"', 'sans-serif'],
        'body': ['"Outfit"', 'sans-serif'],
        'label': ['"Outfit"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['64px', { lineHeight: '68px', letterSpacing: '-0.5px', fontWeight: '400' }],
        'display-lg-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '400' }],
        'headline-lg': ['40px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '400' }],
        'headline-lg-mobile': ['28px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '400' }],
        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.3px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '240ms',
        'surface-exit': '160ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <script>document.documentElement.classList.add('js');</script>
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
    html { scroll-behavior: smooth; }
    [id] { scroll-margin-top: 96px; }

    /* Reveal animations (only hide when JS is active) */
    .js .reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: opacity 600ms cubic-bezier(0.2, 0, 0, 1), transform 600ms cubic-bezier(0.2, 0, 0, 1);
      will-change: opacity, transform;
    }
    .js .reveal.reveal-left { transform: translateX(-24px); }
    .js .reveal.reveal-right { transform: translateX(24px); }
    .js .reveal.reveal-scale { transform: scale(0.96); }
    .js .reveal.reveal-fade { transform: none; }
    .js .reveal.is-visible {
      opacity: 1;
      transform: none;
    }
    .js .reveal-stagger > .reveal-item {
      opacity: 0;
      transform: translateY(16px);
      transition: opacity 560ms cubic-bezier(0.2, 0, 0, 1), transform 560ms cubic-bezier(0.2, 0, 0, 1);
    }
    .js .reveal-stagger.is-visible > .reveal-item {
      opacity: 1;
      transform: none;
    }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(1) { transition-delay: 0ms; }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(2) { transition-delay: 90ms; }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(3) { transition-delay: 180ms; }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(4) { transition-delay: 270ms; }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(5) { transition-delay: 360ms; }
    .js .reveal-stagger.is-visible > .reveal-item:nth-child(6) { transition-delay: 450ms; }

    /* Hero load-in */
    .js .hero-animate { opacity: 0; transform: translateY(20px); animation: heroIn 800ms cubic-bezier(0.2, 0, 0, 1) forwards; }
    .js .hero-animate.hero-delay-1 { animation-delay: 80ms; }
    .js .hero-animate.hero-delay-2 { animation-delay: 180ms; }
    .js .hero-animate.hero-delay-3 { animation-delay: 300ms; }
    .js .hero-animate.hero-delay-4 { animation-delay: 420ms; }
    .js .hero-animate.hero-image { transform: translateY(16px) scale(0.985); animation-name: heroImageIn; animation-duration: 900ms; }
    @keyframes heroIn { to { opacity: 1; transform: none; } }
    @keyframes heroImageIn { to { opacity: 1; transform: none; } }

    /* Microinteractions */
    .hover-lift { transition: transform 220ms cubic-bezier(0.2,0,0,1), box-shadow 220ms cubic-bezier(0.2,0,0,1), border-color 160ms ease, background-color 160ms ease; }
    .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -16px rgba(0,39,67,0.18); }
    .btn-press { transition: transform 120ms ease, box-shadow 160ms ease, background-color 160ms ease, color 160ms ease, opacity 160ms ease; }
    .btn-press:active { transform: translateY(1px) scale(0.99); }

    /* Dialog animations */
    dialog[open] { animation: dialogIn 260ms cubic-bezier(0.2, 0, 0, 1); }
    dialog[open]::backdrop { animation: backdropIn 260ms ease; }
    #add-product-drawer[open] { animation: drawerIn 300ms cubic-bezier(0.2, 0, 0, 1); }
    @keyframes dialogIn {
      from { opacity: 0; transform: translateY(10px) scale(0.98); }
      to { opacity: 1; transform: none; }
    }
    @keyframes drawerIn {
      from { opacity: 0; transform: translateX(32px); }
      to { opacity: 1; transform: none; }
    }
    @keyframes backdropIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .success-pop { animation: successPop 360ms cubic-bezier(0.2, 0, 0, 1); }
    @keyframes successPop {
      from { opacity: 0; transform: translateY(6px) scale(0.98); }
      to { opacity: 1; transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .reveal, .reveal-stagger > .reveal-item {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
      .hero-animate {
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
      }
      .hover-lift, .btn-press { transition: none !important; }
      dialog[open], dialog[open]::backdrop, #add-product-drawer[open], .success-pop { animation: none !important; }
    }
  </style>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "MedicalBusiness",
    "name": "NAERDEX",
    "url": "https://naerdex.com",
    "description": "Suministro de productos farmacéuticos, equipo médico y de laboratorio, productos ortopédicos y veterinarios. Mayoreo y menudeo.",
    "areaServed": "MX"
  }
  </script>
</head>
<body class="min-h-[1024px] bg-light-surface text-light-on-surface font-body antialiased" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- Top Navigation Shell -->
  <header class="sticky top-0 z-40 bg-light-surface-container-lowest/95 border-b border-light-outline-variant/40">
    <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">
      <!-- Brand Emblem -->
      <a href="<?php echo $base; ?>index.php#inicio" class="flex items-center gap-gutter-sm group">
        <div class="w-10 h-10 rounded-md bg-gradient-to-br from-light-primary to-light-secondary flex items-center justify-center shadow-sm">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 4V20M4 12H20" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"></path>
            <circle cx="17.5" cy="6.5" r="2.5" fill="#99EFE5"></circle>
          </svg>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-headline-md text-light-primary leading-none tracking-tight" data-design-text-token="headline-md">NAERDEX</span>
          <span class="font-label text-label-sm text-light-secondary uppercase" data-design-text-token="label-sm">Salud &amp; Cuidado</span>
        </div>
      </a>

      <!-- Navigation Links -->
      <nav class="hidden md:flex items-center gap-gutter-xl" aria-label="Navegación principal">
        <a href="<?php echo $base; ?>index.php#categorias" class="font-label text-label-lg <?php echo ($currentPage === 'categorias') ? 'text-light-primary' : 'text-light-on-surface-variant'; ?> hover:text-light-primary transition-colors duration-state-change" data-design-text-token="label-lg">Categorías</a>
        <a href="<?php echo $base; ?>index.php#catalogo" class="font-label text-label-lg <?php echo ($currentPage === 'catalogo') ? 'text-light-primary' : 'text-light-on-surface-variant'; ?> hover:text-light-primary transition-colors duration-state-change" data-design-text-token="label-lg">Catálogo</a>
        <a href="<?php echo $base; ?>index.php#cobertura" class="font-label text-label-lg <?php echo ($currentPage === 'cobertura') ? 'text-light-primary' : 'text-light-on-surface-variant'; ?> hover:text-light-primary transition-colors duration-state-change" data-design-text-token="label-lg">Mayoreo y menudeo</a>
      </nav>

      <!-- Actions -->
      <div class="flex items-center gap-gutter-sm">
        <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">request_quote</span>
          <span class="font-label text-label-lg" data-design-text-token="label-lg">Solicitar cotización</span>
        </button>
        <button type="button" id="mobile-nav-toggle" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-low text-light-primary border border-light-outline-variant/50" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-nav">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>
    <!-- Mobile nav -->
    <div id="mobile-nav" class="md:hidden hidden border-t border-light-outline-variant/30 bg-light-surface-container-lowest">
      <nav class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col gap-gutter-sm" aria-label="Navegación móvil">
        <a href="<?php echo $base; ?>index.php#categorias" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-2">Categorías</a>
        <a href="<?php echo $base; ?>index.php#catalogo" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-2">Catálogo</a>
        <a href="<?php echo $base; ?>index.php#cobertura" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-2">Mayoreo y menudeo</a>
        <button type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press mt-gutter-xs inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm font-label text-label-lg">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">request_quote</span>
          <span>Solicitar cotización</span>
        </button>
      </nav>
    </div>
  </header>

