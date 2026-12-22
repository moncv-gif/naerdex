<?php
$pageTitle = 'Devoluciones y cambios | NAERDEX';
$pageDescription = 'Política de devoluciones y cambios para productos NAERDEX. Revisa las condiciones aplicables por tipo de producto.';
$currentPage = 'devoluciones';
$canonical = 'https://naerdex.com/pages/devoluciones.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase">Soporte</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">Devoluciones y cambios</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Buscamos que recibas el producto correcto y en buenas condiciones. Estas son nuestras condiciones generales.</p>
    </div>

    <div class="flex flex-col gap-gutter-md">
      <div class="reveal hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-lg shadow-sm">
        <h2 class="font-title text-title-lg text-light-primary">Condiciones generales</h2>
        <ul class="mt-gutter-sm flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant list-disc pl-5">
          <li>Reporta cualquier incidencia dentro de las primeras 48 horas posteriores a la recepción.</li>
          <li>El producto debe conservar empaque, sellos y condiciones originales cuando aplique.</li>
          <li>Por razones sanitarias, ciertos productos farmacéuticos o de uso personal no son elegibles para devolución una vez abiertos.</li>
          <li>Los cambios por defecto de fábrica o error en el surtido se revisan caso por caso.</li>
        </ul>
      </div>
      <div class="reveal hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-lg shadow-sm">
        <h2 class="font-title text-title-lg text-light-primary">Cómo solicitar un cambio</h2>
        <p class="mt-gutter-sm font-body text-body-md text-light-on-surface-variant">Contáctanos con tu folio de cotización/pedido, descripción del producto y evidencia del inconveniente. Nuestro equipo te indicará los pasos a seguir.</p>
        <a href="contacto.php" class="btn-press inline-flex mt-gutter-md items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Ir a contacto</a>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


