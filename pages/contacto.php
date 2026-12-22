<?php
$pageTitle = 'Contacto | NAERDEX';
$pageDescription = 'Contacta a NAERDEX para cotizaciones de productos farmacéuticos, equipo médico, ortopedia y veterinaria. Atención a mayoreo y menudeo.';
$currentPage = 'contacto';
$canonical = 'https://naerdex.com/pages/contacto.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
    <div class="lg:col-span-5 flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase" data-design-text-token="label-md">Contacto</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance" data-design-text-token="display-lg">Hablemos de tu cotización</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
        Atendemos a clínicas, hospitales, farmacias y público general. Cuéntanos qué productos necesitas y te preparamos una cotización personalizada.
      </p>

      <div class="flex flex-col gap-gutter-md mt-gutter-sm">
        <div class="flex items-start gap-gutter-md">
          <div class="w-10 h-10 rounded-md bg-mint-band flex items-center justify-center text-light-secondary shrink-0">
            <span class="material-symbols-outlined" aria-hidden="true">request_quote</span>
          </div>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Cotizaciones</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Respuesta rápida para pedidos por mayoreo y menudeo.</p>
          </div>
        </div>
        <div class="flex items-start gap-gutter-md">
          <div class="w-10 h-10 rounded-md bg-ice-band flex items-center justify-center text-light-primary shrink-0">
            <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
          </div>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Catálogo amplio</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Farmacéuticos, equipo médico, ortopedia y veterinaria en un solo lugar.</p>
          </div>
        </div>
        <div class="flex items-start gap-gutter-md">
          <div class="w-10 h-10 rounded-md bg-mint-band flex items-center justify-center text-light-secondary shrink-0">
            <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
          </div>
          <div>
            <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Atención a volumen</p>
            <p class="font-body text-body-md text-light-on-surface-variant">Precios por volumen para instituciones y compras individuales para pacientes.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="lg:col-span-7 reveal">
      <div class="bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-sm p-gutter-xl hover-lift">
        <h2 class="font-headline text-headline-md text-light-primary mb-gutter-xs" data-design-text-token="headline-md">Solicita tu cotización</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mb-gutter-lg">Completa el formulario y registraremos tu solicitud en pantalla.</p>

        <form id="contact-quote-form" onsubmit="submitContactQuote(event)" class="flex flex-col gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-primary">Categoría de interés</span>
            <select id="contact-category" required class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
              <option value="Productos farmacéuticos">1. Productos farmacéuticos</option>
              <option value="Equipo médico y de laboratorio">2. Equipo médico y de laboratorio</option>
              <option value="Productos ortopédicos">3. Productos ortopédicos</option>
              <option value="Productos veterinarios y para mascotas">4. Productos veterinarios y para mascotas</option>
            </select>
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary">Nombre o institución</span>
              <input id="contact-name" type="text" required placeholder="Ej. Clínica Central" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
            </label>
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary">Correo o WhatsApp</span>
              <input id="contact-contact" type="text" required placeholder="compras@clinica.com" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
            </label>
          </div>
          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-primary">Productos y cantidades estimadas</span>
            <textarea id="contact-details" rows="4" required placeholder="Indica los productos, presentaciones o cantidades que deseas cotizar..." class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20"></textarea>
          </label>

          <div id="contact-success" hidden class="rounded-md bg-mint-band border border-light-secondary/40 p-gutter-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">check_circle</span>
            <div>
              <p class="font-title text-title-md text-light-primary">Solicitud registrada</p>
              <p id="contact-success-text" class="font-body text-body-md text-light-on-surface-variant"></p>
            </div>
          </div>

          <div class="flex justify-end">
            <button type="submit" class="btn-press px-gutter-xl py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Enviar solicitud</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<script>
  function submitContactQuote(event) {
    event.preventDefault();
    var cat = document.getElementById('contact-category').value;
    var name = document.getElementById('contact-name').value.trim();
    var folio = 'NX-' + Math.floor(10000 + Math.random() * 89999);
    var box = document.getElementById('contact-success');
    var text = document.getElementById('contact-success-text');
    text.textContent = 'Folio ' + folio + ' para "' + cat + '" (' + name + '). Tu solicitud quedó registrada en pantalla.';
    box.hidden = false;
    box.classList.remove('success-pop');
    void box.offsetWidth;
    box.classList.add('success-pop');
  }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>


