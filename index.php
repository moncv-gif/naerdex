<?php
$pageTitle = 'NAERDEX — Productos Farmacéuticos, Equipo Médico, Ortopedia y Veterinaria';
$pageDescription = 'NAERDEX. Suministro de productos farmacéuticos, equipo médico y de laboratorio, productos ortopédicos y veterinarios. Cotizaciones para clínicas, farmacias y público general.';
$currentPage = 'inicio';
$canonical = 'https://naerdex.com/';
$extraScripts = ['assets/catalogo.js'];
include 'includes/header.php';
?>

  <main id="inicio">
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-light-surface via-ice-band to-mint-band border-b border-light-outline-variant/30">
      <div class="max-w-7xl mx-auto px-gutter-lg py-gutter-xl lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <!-- Left Specimen Media Pane (5 cols) -->
        <div class="lg:col-span-5 relative hero-animate hero-image hero-delay-1">
          <div class="relative rounded-lg overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant/40 shadow-[0_24px_48px_-16px_rgba(0,39,67,0.16)] hover-lift">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrDYHXUi-Fm1EWjaL5wQBDLElA9A2OpJoB29Hkaw_zWrOTB0v5h2tM5Pg4hAD47i0uIFwXkQ-G303J3FzhA7iZLMl5VlMTLQtQAkTXtK_3bEoHy7TCUuG7oO3WUqnGuFbz6m4Ik6RUXNRfl0uqKuJgUmtrYL5nxblrzVzx4dGcpkXttIuk7EmXhQMNkzA7y7kjhqv-xMfeX_7BNjmDYuQ-Wk2IPcA0ylA40vqcmzY6JX_0SfxObfv6n-" alt="Insumos clínicos, frascos farmacéuticos y detalles botánicos de NAERDEX" class="w-full h-[460px] object-cover">
            <div class="p-gutter-lg bg-light-surface-container-lowest border-t border-light-outline-variant/30 flex items-center justify-between gap-gutter-md">
              <div>
                <p class="font-label text-label-sm text-light-secondary uppercase" data-design-text-token="label-sm">Abastecimiento certificado</p>
                <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Clínicas, farmacias y pacientes</p>
              </div>
              <span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-design-text-token="label-md">4 Líneas</span>
            </div>
          </div>
        </div>

        <!-- Right Display Title + 2x2 Category Tile Grid (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-gutter-lg relative">
          <svg class="hidden lg:block absolute -top-6 -right-4 w-36 h-36 text-light-secondary/10 pointer-events-none" viewBox="0 0 120 120" fill="currentColor" aria-hidden="true">
            <path d="M60 10C60 10 92 28 92 60C92 92 60 110 60 110C60 110 28 92 28 60C28 28 60 10 60 10ZM60 32V88M36 60H84" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
          </svg>

          <div class="flex flex-col gap-gutter-md relative z-10">
            <div class="hero-animate hero-delay-1 inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-surface-container-lowest border border-light-outline-variant/50 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-light-secondary"></span>
              <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Distribución médica integral · Mayoreo y menudeo</span>
            </div>

            <h1 class="hero-animate hero-delay-2 font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance" data-design-text-token="display-lg">
              Salud, equipamiento y cuidado en cuatro líneas especializadas
            </h1>

            <p class="hero-animate hero-delay-3 font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
              En NAERDEX conectamos a hospitales, consultorios, farmacias y familias con medicamentos, equipo de diagnóstico, ortopedia y cuidado veterinario. Cotiza por categoría en minutos.
            </p>
          </div>

          <!-- 2x2 Interactive Category Tile Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md relative z-10 reveal-stagger hero-animate hero-delay-4">
            <a href="#cat-farmaceuticos" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal-item hover-lift bg-light-surface-container-lowest rounded-md border border-light-outline-variant/50 p-gutter-lg shadow-sm hover:border-light-secondary hover:bg-mint-band/50 flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">1. Productos farmacéuticos</span>
                <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">medication</span>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Analgésicos, antibióticos, vitaminas y soluciones médicas.</p>
            </a>

            <a href="#cat-equipo" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal-item hover-lift bg-light-surface-container-lowest rounded-md border border-light-outline-variant/50 p-gutter-lg shadow-sm hover:border-light-secondary hover:bg-mint-band/50 flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">2. Equipo médico y laboratorio</span>
                <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">stethoscope</span>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Camillas, oxímetros, baumanómetros y microscopios.</p>
            </a>

            <a href="#cat-ortopedicos" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal-item hover-lift bg-light-surface-container-lowest rounded-md border border-light-outline-variant/50 p-gutter-lg shadow-sm hover:border-light-secondary hover:bg-mint-band/50 flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">3. Productos ortopédicos</span>
                <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">accessibility_new</span>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Rodilleras, fajas lumbares, muletas, andaderas y bastones.</p>
            </a>

            <a href="#cat-veterinarios" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal-item hover-lift bg-light-surface-container-lowest rounded-md border border-light-outline-variant/50 p-gutter-lg shadow-sm hover:border-light-secondary hover:bg-mint-band/50 flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between">
                <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">4. Veterinaria y mascotas</span>
                <span class="material-symbols-outlined text-light-secondary text-title-lg" aria-hidden="true">pets</span>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Desparasitantes, vitaminas, transportadoras y accesorios.</p>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 4 Main Categories Showcase -->
    <section id="categorias" class="py-section bg-light-surface">
      <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-sm max-w-2xl reveal">
            <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Divisiones principales</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance" data-design-text-token="headline-lg">
              Cuatro categorías diseñadas para cada necesidad clínica
            </h2>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md reveal reveal-fade" data-design-text-token="body-md">
            Selecciona cualquier línea para solicitar una cotización directa o explorar los productos disponibles.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
          <!-- Category 1: Productos farmacéuticos -->
          <article id="cat-farmaceuticos" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="reveal hover-lift h-full bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-[0_16px_40px_-14px_rgba(0,39,67,0.12)] overflow-hidden flex flex-col">
            <div class="relative h-60 bg-ice-band overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDlJ7-gPNuJi7-aJ_a5of6f20FMSQmC6CCrCutiVmByO74Q__z7EtjpZ1Rx3gI6HsJT9-4RTr7H_oifBGyAAfFAv2_Ygz-5mPAjI-diCii28_LV5fIcQeXtIjHQXsLQUYYVr0A_s93I3300E7wW3w0Dkbnx4sFZ_kuBgwPPO0iN6ts3-ILksnQMebBI6MHsMr8titgt1D9TvVt9FaIqgkFNAcctS4q-L2rJOp6TDyaE5FuxFy8" alt="Productos farmacéuticos NAERDEX: medicamentos, vitaminas y soluciones médicas" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Productos farmacéuticos</h3>
                <span class="px-3 py-1 rounded-full bg-ice-band text-light-primary font-label text-label-sm uppercase" data-design-text-token="label-sm">Línea 01</span>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Suministro confiable de medicamentos, analgésicos, antibióticos, antiinflamatorios, vitaminas, soluciones médicas y productos hospitalarios para farmacias, clínicas y pacientes.
              </p>
              <footer class="mt-auto pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm hover:bg-light-primary-container transition-colors duration-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Solicitar cotización</span>
                </button>
                <button type="button" onclick="filterAndScroll('Productos farmacéuticos')" class="btn-press inline-flex items-center gap-1 px-gutter-md py-2 rounded-full text-light-secondary hover:bg-mint-band font-label text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Ver productos</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                </button>
              </footer>
            </div>
          </article>

          <!-- Category 2: Equipo médico y de laboratorio -->
          <article id="cat-equipo" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="reveal hover-lift h-full bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-[0_16px_40px_-14px_rgba(0,39,67,0.12)] overflow-hidden flex flex-col">
            <div class="relative h-60 bg-mint-band overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDQdu8NwB0NKWl-NVhm6KPrXerM9LTSMUat0fZcTCM2NT-IWk3jPJqiXd9sRmG2mlsXkRtXTmJKJcH2lKZZ1jFO2ubAnIsp1lDJsg2fPaW14NsGbtPeB12IpekzglVsuHXC1nMf7-kDa7PQ3Xesl1EMZxkSWez12FbQvPdVdQ9Qm3icPbi6MmeAROlOuWEMOFhyTA01ZRGgwfcVkvSsTP_1SM6-JRF_rncwe-GjcPapK2Z5DyHk3zYH" alt="Equipo médico y de laboratorio NAERDEX: estetoscopio, oxímetro, baumanómetro y microscopio" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Equipo médico y de laboratorio</h3>
                <span class="px-3 py-1 rounded-full bg-mint-band text-light-secondary font-label text-label-sm uppercase" data-design-text-token="label-sm">Línea 02</span>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Equipamiento integral con camillas, camas hospitalarias, sillas de ruedas, baumanómetros, estetoscopios, oxímetros, microscopios e instrumental de laboratorio de alta precisión.
              </p>
              <footer class="mt-auto pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openQuoteModal('Equipo médico y de laboratorio')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm hover:bg-light-primary-container transition-colors duration-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Solicitar cotización</span>
                </button>
                <button type="button" onclick="filterAndScroll('Equipo médico y de laboratorio')" class="btn-press inline-flex items-center gap-1 px-gutter-md py-2 rounded-full text-light-secondary hover:bg-mint-band font-label text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Ver productos</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                </button>
              </footer>
            </div>
          </article>

          <!-- Category 3: Productos ortopédicos -->
          <article id="cat-ortopedicos" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="reveal hover-lift h-full bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-[0_16px_40px_-14px_rgba(0,39,67,0.12)] overflow-hidden flex flex-col">
            <div class="relative h-60 bg-ice-band overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrBwad71dK3xjGo-jlEhnV9m6hQk0Y3G4WxvtxmW74TlO6BBhBI8w9Wr7OZKhUz4D_ptQskGSyP235ESB0dKKLEnOW1LmMmfADFYjMtXLxh8FiADD52ET9yQLYpo9fpWwIrUqSj-mtU6mCrGnpwDJRJslaEmzfXx-VOTxK0QsDwgFLKRs745XCWQ5PQhNA3LUcgK21VUksxVnxAYgpK6awzaV58G7o8Z2DDYly7FJMg51gpvGW4JLDCSBQ" alt="Productos ortopédicos NAERDEX: rodillera, faja lumbar y bastón ergonómico" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Productos ortopédicos</h3>
                <span class="px-3 py-1 rounded-full bg-ice-band text-light-primary font-label text-label-sm uppercase" data-design-text-token="label-sm">Línea 03</span>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Soporte y rehabilitación con rodilleras, fajas lumbares, muñequeras, tobilleras, collarines, plantillas, muletas, andaderas y bastones ergonómicos para movilidad segura.
              </p>
              <footer class="mt-auto pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openQuoteModal('Productos ortopédicos')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm hover:bg-light-primary-container transition-colors duration-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Solicitar cotización</span>
                </button>
                <button type="button" onclick="filterAndScroll('Productos ortopédicos')" class="btn-press inline-flex items-center gap-1 px-gutter-md py-2 rounded-full text-light-secondary hover:bg-mint-band font-label text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Ver productos</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                </button>
              </footer>
            </div>
          </article>

          <!-- Category 4: Productos veterinarios y para mascotas -->
          <article id="cat-veterinarios" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="reveal hover-lift h-full bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-[0_16px_40px_-14px_rgba(0,39,67,0.12)] overflow-hidden flex flex-col">
            <div class="relative h-60 bg-mint-band overflow-hidden">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDp-vfg9V9OEwOn03ewUKtqcS_35y0gyudBC5O9ofmo2SXU9yCeuyqJYK2H43RJYd6qPDtRYqXmsLIqcwAfdQv4PVAWIOmn5TsTYYbp_ZJZ3hVPSus2kM71C0b4iQESBsjjmvmhd6X4vJ6EpDME-u30r2O3Y-14oCWl7czfWQXXwNvVjDlohfrpK02jC6sowkg4YWm4oIJj-Kg-njERjQztQ1MH9vvky9keOXyD0jv9fUCCw1iRKIbA-A" alt="Productos veterinarios y para mascotas NAERDEX: cachorro, transportadora, cama y suplemento" class="w-full h-full object-cover">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
              <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Productos veterinarios y para mascotas</h3>
                <span class="px-3 py-1 rounded-full bg-mint-band text-light-secondary font-label text-label-sm uppercase" data-design-text-token="label-sm">Línea 04</span>
              </header>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Bienestar animal completo: medicamentos veterinarios, desparasitantes, vitaminas, antiparasitarios, correas, collares, transportadoras, camas y accesorios para mascotas.
              </p>
              <footer class="mt-auto pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openQuoteModal('Productos veterinarios y para mascotas')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary shadow-sm hover:bg-light-primary-container transition-colors duration-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Solicitar cotización</span>
                </button>
                <button type="button" onclick="filterAndScroll('Productos veterinarios y para mascotas')" class="btn-press inline-flex items-center gap-1 px-gutter-md py-2 rounded-full text-light-secondary hover:bg-mint-band font-label text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Ver productos</span>
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_downward</span>
                </button>
              </footer>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Extensible Product Catalog Band -->
    <section id="catalogo" class="py-section bg-gradient-to-b from-mint-band/70 via-ice-band/60 to-light-surface border-t border-light-outline-variant/30">
      <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md reveal">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Catálogo extensible</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
              Explora o agrega nuevos productos
            </h2>
          </div>

          <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" onclick="openAddProductDrawer()" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant shadow-sm hover:bg-ice-band transition-colors duration-state-change self-start md:self-auto">
            <span class="material-symbols-outlined text-title-md text-light-secondary" aria-hidden="true">add_circle</span>
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Agregar producto al catálogo</span>
          </button>
        </div>

        <div class="reveal flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md bg-light-surface-container-lowest p-gutter-md rounded-lg border border-light-outline-variant/40 shadow-sm">
          <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Filtrar catálogo por categoría">
            <button type="button" data-filter="Todos" onclick="setCategoryFilter('Todos')" class="filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Todos</span>
            </button>
            <button type="button" data-filter="Productos farmacéuticos" onclick="setCategoryFilter('Productos farmacéuticos')" class="filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-surface-container-low text-light-on-surface-variant hover:bg-ice-band transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Farmacéuticos</span>
            </button>
            <button type="button" data-filter="Equipo médico y de laboratorio" onclick="setCategoryFilter('Equipo médico y de laboratorio')" class="filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-surface-container-low text-light-on-surface-variant hover:bg-ice-band transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Equipo médico</span>
            </button>
            <button type="button" data-filter="Productos ortopédicos" onclick="setCategoryFilter('Productos ortopédicos')" class="filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-surface-container-low text-light-on-surface-variant hover:bg-ice-band transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Ortopedia</span>
            </button>
            <button type="button" data-filter="Productos veterinarios y para mascotas" onclick="setCategoryFilter('Productos veterinarios y para mascotas')" class="filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-surface-container-low text-light-on-surface-variant hover:bg-ice-band transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Veterinaria</span>
            </button>
          </div>

          <div class="relative w-full lg:w-72">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant text-title-md" aria-hidden="true">search</span>
            <input id="catalog-search" type="search" oninput="renderCatalog()" placeholder="Buscar producto o SKU..." aria-label="Buscar producto o código SKU" class="w-full rounded-full bg-light-surface-container-low border border-light-outline-variant/60 pl-10 pr-gutter-md py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:border-light-secondary focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-light-secondary/20">
          </div>
        </div>

        <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
          <!-- Populated by assets/catalogo.js -->
        </div>

        <div id="catalog-empty" hidden class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-display-lg-mobile text-light-secondary" aria-hidden="true">inventory_2</span>
          <p class="font-title text-title-lg text-light-primary" data-design-text-token="title-lg">No encontramos productos con ese filtro</p>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Prueba otro término o agrega un nuevo producto directamente al catálogo.</p>
        </div>
      </div>
    </section>

    <!-- Wholesale & Retail Coverage Strip -->
    <section id="cobertura" class="py-section bg-light-surface">
      <div class="max-w-7xl mx-auto px-gutter-lg">
        <div class="reveal reveal-scale rounded-lg bg-gradient-to-r from-light-primary to-light-secondary text-light-on-primary p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center shadow-lg">
          <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-secondary-container uppercase" data-design-text-token="label-md">Atención dual NAERDEX</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary" data-design-text-token="headline-lg">
              Precios por volumen para clínicas y atención directa para pacientes
            </h2>
            <p class="font-body text-body-lg text-light-on-primary/90 max-w-2xl" data-design-text-token="body-lg">
              Ya sea que necesites equipar un hospital completo o adquirir insumos ortopédicos y veterinarios para casa, nuestro equipo prepara tu cotización personalizada en menos de 2 horas.
            </p>
          </div>
          <div class="lg:col-span-4 flex lg:justify-end">
            <button type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg shadow-md hover:bg-mint-band transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_document</span>
              <span data-design-text-token="label-lg">Cotizar pedido ahora</span>
            </button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Add New Product Drawer (Extensibility) -->
  <dialog id="add-product-drawer" data-component-id="modal-drawer" data-component-type="modal" data-component-variant="drawer" aria-labelledby="add-drawer-title" class="ml-auto mr-0 my-0 h-full max-h-none w-full max-w-md rounded-l-lg bg-light-surface-container-lowest text-light-on-surface p-0 shadow-2xl border-l border-light-outline-variant/40 backdrop:bg-light-primary/40">
    <header class="flex items-center justify-between p-gutter-lg border-b border-light-outline-variant/30 bg-mint-band">
      <div>
        <h2 id="add-drawer-title" class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Agregar nuevo producto</h2>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">El catálogo se actualiza al instante.</p>
      </div>
      <button type="button" onclick="closeAddProductDrawer()" aria-label="Cerrar panel" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </header>

    <form id="add-product-form" onsubmit="submitNewProduct(event)" class="p-gutter-lg flex flex-col gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Categoría</span>
        <select id="new-prod-category" required class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
          <option value="Productos farmacéuticos">1. Productos farmacéuticos</option>
          <option value="Equipo médico y de laboratorio">2. Equipo médico y de laboratorio</option>
          <option value="Productos ortopédicos">3. Productos ortopédicos</option>
          <option value="Productos veterinarios y para mascotas">4. Productos veterinarios y para mascotas</option>
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Nombre del producto</span>
        <input id="new-prod-name" type="text" required placeholder="Ej. Nebulizador Ultrasónico Portátil" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Código SKU</span>
        <input id="new-prod-sku" type="text" required placeholder="Ej. NX-EQ-412" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Descripción breve</span>
        <textarea id="new-prod-desc" rows="3" required placeholder="Especificación clínica, presentación o uso recomendado..." class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20"></textarea>
      </label>

      <div class="pt-gutter-md flex items-center justify-end gap-gutter-sm border-t border-light-outline-variant/30">
        <button type="button" onclick="closeAddProductDrawer()" class="px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg">
          <span data-design-text-token="label-lg">Cancelar</span>
        </button>
        <button type="submit" class="px-gutter-lg py-2.5 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change">
          <span data-design-text-token="label-lg">Guardar en catálogo</span>
        </button>
      </div>
    </form>
  </dialog>

<?php include 'includes/footer.php'; ?>
