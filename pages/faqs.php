<?php
$pageTitle = 'Preguntas frecuentes | NAERDEX';
$pageDescription = 'Respuestas a preguntas frecuentes sobre cotizaciones, mayoreo, menudeo y categorías de productos NAERDEX.';
$currentPage = 'faqs';
$canonical = 'https://naerdex.com/pages/faqs.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase">Soporte</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">Preguntas frecuentes</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Resolvemos las dudas más comunes sobre nuestro catálogo y cotizaciones.</p>
    </div>

    <div class="flex flex-col gap-gutter-md">
      <details class="reveal bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 p-gutter-lg shadow-sm group hover-lift">
        <summary class="font-title text-title-md text-light-primary cursor-pointer list-none flex items-center justify-between gap-gutter-md">¿Qué productos maneja NAERDEX?<span class="material-symbols-outlined text-light-secondary group-open:rotate-180 transition-transform">expand_more</span></summary>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Manejamos cuatro líneas: productos farmacéuticos, equipo médico y de laboratorio, productos ortopédicos, y productos veterinarios y para mascotas.</p>
      </details>
      <details class="reveal bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 p-gutter-lg shadow-sm group hover-lift">
        <summary class="font-title text-title-md text-light-primary cursor-pointer list-none flex items-center justify-between gap-gutter-md">¿Atienden mayoreo y menudeo?<span class="material-symbols-outlined text-light-secondary group-open:rotate-180 transition-transform">expand_more</span></summary>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Sí. Atendemos compras por volumen para clínicas, hospitales y farmacias, y también ventas al público general y pacientes.</p>
      </details>
      <details class="reveal bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 p-gutter-lg shadow-sm group hover-lift">
        <summary class="font-title text-title-md text-light-primary cursor-pointer list-none flex items-center justify-between gap-gutter-md">¿Cómo solicito una cotización?<span class="material-symbols-outlined text-light-secondary group-open:rotate-180 transition-transform">expand_more</span></summary>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Puedes usar el botón “Solicitar cotización” en cualquier página o desde el catálogo. Selecciona la categoría, indica tus datos y los productos/cantidades que necesitas. Al enviar, recibirás un folio de confirmación en pantalla.</p>
      </details>
      <details class="reveal bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 p-gutter-lg shadow-sm group hover-lift">
        <summary class="font-title text-title-md text-light-primary cursor-pointer list-none flex items-center justify-between gap-gutter-md">¿Puedo agregar productos al catálogo?<span class="material-symbols-outlined text-light-secondary group-open:rotate-180 transition-transform">expand_more</span></summary>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Sí. El catálogo incluye la opción “Agregar producto al catálogo” para registrar nuevos productos. Por el momento se guardan localmente en tu navegador (localStorage).</p>
      </details>
      <details class="reveal bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 p-gutter-lg shadow-sm group hover-lift">
        <summary class="font-title text-title-md text-light-primary cursor-pointer list-none flex items-center justify-between gap-gutter-md">¿Manejan productos veterinarios?<span class="material-symbols-outlined text-light-secondary group-open:rotate-180 transition-transform">expand_more</span></summary>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm">Sí. Contamos con línea veterinaria y para mascotas: medicamentos, desparasitantes, vitaminas, antiparasitarios, correas, collares, transportadoras, camas y accesorios.</p>
      </details>
    </div>

    <div class="reveal rounded-lg bg-ice-band border border-light-outline-variant/30 p-gutter-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md">
      <div>
        <p class="font-title text-title-lg text-light-primary">¿No encontraste lo que buscabas?</p>
        <p class="font-body text-body-md text-light-on-surface-variant">Solicita una cotización y te ayudamos a localizar el producto.</p>
      </div>
      <button type="button" onclick="openQuoteModal('Productos farmacéuticos')" class="btn-press inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Solicitar cotización</button>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


