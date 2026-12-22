<?php
$pageTitle = 'Sobre nosotros | NAERDEX';
$pageDescription = 'Conoce NAERDEX: distribución de productos farmacéuticos, equipo médico, ortopedia y suministros veterinarios para clínicas, farmacias y público general.';
$currentPage = 'sobre-nosotros';
$canonical = 'https://naerdex.com/pages/sobre-nosotros.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="max-w-3xl flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Sobre NAERDEX</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance" data-design-text-token="display-lg">Salud y cuidado con suministro confiable</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
        NAERDEX es una empresa enfocada en el abastecimiento de insumos para el sector salud, rehabilitación y bienestar animal. Conectamos a clínicas, hospitales, farmacias y público general con productos de calidad en cuatro líneas especializadas.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg reveal-stagger">
      <article class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl shadow-sm flex flex-col gap-gutter-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">target</span>
        <h2 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Nuestra misión</h2>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Facilitar el acceso a productos farmacéuticos, equipo médico, ortopédico y veterinario con atención ágil, cotizaciones claras y servicio para mayoreo y menudeo.</p>
      </article>
      <article class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl shadow-sm flex flex-col gap-gutter-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">visibility</span>
        <h2 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Nuestra visión</h2>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Ser un aliado confiable para profesionales de la salud y familias, ofreciendo un catálogo completo y en crecimiento que responda a cada necesidad clínica y de cuidado.</p>
      </article>
    </div>

    <div class="reveal bg-gradient-to-r from-mint-band to-ice-band rounded-lg border border-light-outline-variant/30 p-gutter-xl">
      <h2 class="font-headline text-headline-md text-light-primary mb-gutter-md" data-design-text-token="headline-md">Nuestras cuatro líneas</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        <div class="flex gap-gutter-sm items-start">
          <span class="material-symbols-outlined text-light-secondary mt-0.5" aria-hidden="true">medication</span>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Farmacéuticos</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Medicamentos y soluciones médicas.</p>
          </div>
        </div>
        <div class="flex gap-gutter-sm items-start">
          <span class="material-symbols-outlined text-light-secondary mt-0.5" aria-hidden="true">stethoscope</span>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Equipo médico</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Diagnóstico e instrumental clínico.</p>
          </div>
        </div>
        <div class="flex gap-gutter-sm items-start">
          <span class="material-symbols-outlined text-light-secondary mt-0.5" aria-hidden="true">accessibility_new</span>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Ortopedia</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Soporte, movilidad y rehabilitación.</p>
          </div>
        </div>
        <div class="flex gap-gutter-sm items-start">
          <span class="material-symbols-outlined text-light-secondary mt-0.5" aria-hidden="true">pets</span>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Veterinaria</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Salud y cuidado para mascotas.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="flex flex-wrap gap-gutter-md reveal">
      <a href="../index.php#catalogo" class="btn-press inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Ver catálogo</a>
      <button type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-ice-band transition-colors duration-state-change">Solicitar cotización</button>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


