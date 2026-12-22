<?php
$pageTitle = 'Envíos y entregas | NAERDEX';
$pageDescription = 'Información sobre envíos y entregas de productos NAERDEX para clínicas, farmacias y público general.';
$currentPage = 'envios';
$canonical = 'https://naerdex.com/pages/envios.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase">Logística</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">Envíos y entregas</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Coordinamos la entrega de tus productos según el tipo de pedido y la ubicación.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg reveal-stagger">
      <div class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-lg shadow-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">local_shipping</span>
        <h2 class="font-title text-title-lg text-light-primary mt-gutter-sm">Envío a domicilio</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Entregas coordinadas para pedidos de menudeo y mayoreo. Los tiempos se confirman en la cotización.</p>
      </div>
      <div class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-lg shadow-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">storefront</span>
        <h2 class="font-title text-title-lg text-light-primary mt-gutter-sm">Recolección</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Opción de recolección disponible según disponibilidad del producto y punto de entrega acordado.</p>
      </div>
      <div class="reveal-item hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-lg shadow-sm">
        <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">package_2</span>
        <h2 class="font-title text-title-lg text-light-primary mt-gutter-sm">Pedidos por volumen</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Para clínicas y farmacias, coordinamos entregas programadas y condiciones especiales por volumen.</p>
      </div>
    </div>

    <div class="reveal bg-mint-band rounded-lg border border-light-outline-variant/30 p-gutter-xl">
      <p class="font-body text-body-md text-light-on-surface-variant"><strong class="text-light-primary">Nota:</strong> Los costos y tiempos de envío se confirman al momento de la cotización, según la categoría, volumen y destino.</p>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


