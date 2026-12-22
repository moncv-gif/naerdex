<?php
$pageTitle = 'Cobertura | NAERDEX';
$pageDescription = 'NAERDEX atiende clínicas, hospitales, farmacias y público general con mayoreo y menudeo.';
$currentPage = 'tiendas';
$canonical = 'https://naerdex.com/pages/tiendas.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase">Cobertura</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">Atención para instituciones y público general</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Surtimos productos médicos, ortopédicos y veterinarios con atención personalizada por mayoreo y menudeo.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg reveal-stagger">
      <div class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl shadow-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">apartment</span>
        <h2 class="font-headline text-headline-md text-light-primary mt-gutter-sm">Mayoreo</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Clínicas, hospitales, consultorios y farmacias. Cotizaciones por volumen y surtido recurrente.</p>
      </div>
      <div class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl shadow-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">person</span>
        <h2 class="font-headline text-headline-md text-light-primary mt-gutter-sm">Menudeo</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Pacientes y público general. Te ayudamos a encontrar el producto adecuado para tu necesidad.</p>
      </div>
    </div>

    <div class="reveal reveal-scale rounded-lg bg-gradient-to-r from-light-primary to-light-secondary text-light-on-primary p-gutter-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
      <div>
        <p class="font-title text-title-lg">¿Necesitas una cotización?</p>
        <p class="font-body text-body-md text-light-on-primary/90">Te respondemos con una propuesta personalizada.</p>
      </div>
      <button type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-mint-band transition-colors duration-state-change">Cotizar ahora</button>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


