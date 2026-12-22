  <!-- Footer -->
  <footer class="bg-light-surface-container-lowest border-t border-light-outline-variant/40 py-gutter-xl">
    <div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
      <div class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <span class="font-headline text-title-lg text-light-primary" data-design-text-token="title-lg">NAERDEX</span>
          <span class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">· Catálogo Médico, Ortopédico y Veterinario</span>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant text-center sm:text-right" data-design-text-token="body-md">
          Cotizaciones para clínicas, farmacias y público general.
        </p>
      </div>
      <div class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md border-t border-light-outline-variant/30 pt-gutter-md">
        <nav class="flex flex-wrap items-center justify-center gap-x-gutter-lg gap-y-gutter-sm" aria-label="Enlaces de pie">
          <a href="<?php echo $base ?? ''; ?>pages/sobre-nosotros.php" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Sobre nosotros</a>
          <a href="<?php echo $base ?? ''; ?>pages/contacto.php" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Contacto</a>
          <a href="<?php echo $base ?? ''; ?>pages/envios.php" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Envíos</a>
          <a href="<?php echo $base ?? ''; ?>pages/devoluciones.php" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Devoluciones</a>
          <a href="<?php echo $base ?? ''; ?>pages/faqs.php" class="font-label text-label-md text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">FAQs</a>
        </nav>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">&copy; 2026 NAERDEX. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

  <!-- Quick Quote Modal (Global) -->
  <dialog id="quote-modal" data-component-id="modal-standard" data-component-type="modal" data-component-variant="standard" aria-labelledby="quote-modal-title" aria-describedby="quote-modal-desc" class="w-full max-w-lg rounded-lg bg-light-surface-container-lowest text-light-on-surface p-0 shadow-2xl border border-light-outline-variant/40 backdrop:bg-light-primary/40">
    <header class="flex items-start justify-between gap-gutter-md p-gutter-lg border-b border-light-outline-variant/30 bg-gradient-to-r from-ice-band to-mint-band">
      <div>
        <h2 id="quote-modal-title" class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">Solicitar cotización</h2>
        <p id="quote-modal-desc" class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Respuesta rápida para mayoreo y menudeo.</p>
      </div>
      <button type="button" onclick="closeQuoteModal()" aria-label="Cerrar diálogo" class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </header>

    <form id="quote-form" onsubmit="submitQuoteForm(event)" class="p-gutter-lg flex flex-col gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Categoría de interés</span>
        <select id="quote-category" required class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
          <option value="Productos farmacéuticos">1. Productos farmacéuticos</option>
          <option value="Equipo médico y de laboratorio">2. Equipo médico y de laboratorio</option>
          <option value="Productos ortopédicos">3. Productos ortopédicos</option>
          <option value="Productos veterinarios y para mascotas">4. Productos veterinarios y para mascotas</option>
        </select>
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Tipo de compra</span>
        <select id="quote-buyer-type" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
          <option value="Clínica / Hospital / Farmacia (Mayoreo)">Clínica / Hospital / Farmacia (Mayoreo)</option>
          <option value="Público general / Paciente (Menudeo)">Público general / Paciente (Menudeo)</option>
        </select>
      </label>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Nombre o institución</span>
          <input id="quote-name" type="text" required placeholder="Ej. Clínica Central" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Correo o WhatsApp</span>
          <input id="quote-contact" type="text" required placeholder="compras@clinica.com" class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20">
        </label>
      </div>

      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Productos y cantidades estimadas</span>
        <textarea id="quote-details" rows="3" required placeholder="Indica los productos, presentaciones o cantidades que deseas cotizar..." class="w-full rounded-DEFAULT bg-light-surface-container-lowest border border-light-outline-variant px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-secondary focus:ring-2 focus:ring-light-secondary/20"></textarea>
      </label>

      <div id="quote-success" hidden class="rounded-md bg-mint-band border border-light-secondary/40 p-gutter-md flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">check_circle</span>
        <div>
          <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Solicitud registrada</p>
          <p id="quote-success-text" class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md"></p>
        </div>
      </div>

      <footer class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant/30">
        <button type="button" onclick="closeQuoteModal()" class="btn-press px-gutter-lg py-2.5 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg">
          <span data-design-text-token="label-lg">Cancelar</span>
        </button>
        <button type="submit" class="btn-press px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
          <span data-design-text-token="label-lg">Enviar solicitud</span>
        </button>
      </footer>
    </form>
  </dialog>

  <script>
    // Mobile nav toggle
    (function () {
      var toggle = document.getElementById('mobile-nav-toggle');
      var nav = document.getElementById('mobile-nav');
      if (!toggle || !nav) return;
      toggle.addEventListener('click', function () {
        var isOpen = !nav.classList.contains('hidden');
        nav.classList.toggle('hidden', isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
        var icon = toggle.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = isOpen ? 'menu' : 'close';
      });
      nav.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
          nav.classList.add('hidden');
          toggle.setAttribute('aria-expanded', 'false');
          var icon = toggle.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = 'menu';
        });
      });
    })();

    // Scroll reveal
    (function () {
      var prefersReduced = false;
      try {
        prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      } catch (e) {}

      function getItems(root) {
        return (root || document).querySelectorAll('.reveal, .reveal-stagger');
      }
      function show(el) { el.classList.add('is-visible'); }
      function showAll(root) {
        var els = getItems(root);
        for (var i = 0; i < els.length; i++) show(els[i]);
      }

      window.naerdexReveal = function (root) {
        try {
          var els = getItems(root);
          if (!els.length) return;
          if (prefersReduced || !('IntersectionObserver' in window)) {
            for (var i = 0; i < els.length; i++) show(els[i]);
            return;
          }
          var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
              if (entry.isIntersecting) {
                show(entry.target);
                observer.unobserve(entry.target);
              }
            });
          }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
          for (var j = 0; j < els.length; j++) {
            if (!els[j].classList.contains('is-visible')) observer.observe(els[j]);
          }
          // Fallback: never leave content hidden
          setTimeout(function () {
            for (var k = 0; k < els.length; k++) show(els[k]);
          }, 4000);
        } catch (e) {
          showAll(root);
        }
      };

      function init() {
        window.naerdexReveal(document);
        // Extra safety fallback
        setTimeout(function () { showAll(document); }, 4000);
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
      } else {
        init();
      }
    })();

    // Quote modal (global, available on all pages)
    function openQuoteModal(category, productLabel) {
      var dialog = document.getElementById('quote-modal');
      var catSelect = document.getElementById('quote-category');
      var details = document.getElementById('quote-details');
      var successBox = document.getElementById('quote-success');
      var mobileNav = document.getElementById('mobile-nav');
      var mobileToggle = document.getElementById('mobile-nav-toggle');
      if (mobileNav) mobileNav.classList.add('hidden');
      if (mobileToggle) {
        mobileToggle.setAttribute('aria-expanded', 'false');
        var icon = mobileToggle.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = 'menu';
      }
      if (!dialog) return;
      if (successBox) successBox.hidden = true;
      if (category && catSelect) catSelect.value = category;
      if (details) details.value = productLabel ? 'Solicito cotización para: ' + productLabel : '';
      if (typeof dialog.showModal === 'function') {
        dialog.showModal();
      } else {
        dialog.setAttribute('open', 'open');
      }
    }

    function closeQuoteModal() {
      var dialog = document.getElementById('quote-modal');
      if (!dialog) return;
      if (typeof dialog.close === 'function') dialog.close();
      else dialog.removeAttribute('open');
    }

    function submitQuoteForm(event) {
      event.preventDefault();
      var cat = document.getElementById('quote-category').value;
      var buyer = document.getElementById('quote-buyer-type').value;
      var folio = 'NX-' + Math.floor(10000 + Math.random() * 89999);
      var successBox = document.getElementById('quote-success');
      var successText = document.getElementById('quote-success-text');
      if (successText) {
        successText.textContent = 'Folio ' + folio + ' para "' + cat + '" (' + buyer + '). Te responderemos en breve.';
      }
      if (successBox) {
        successBox.hidden = false;
        successBox.classList.remove('success-pop');
        void successBox.offsetWidth;
        successBox.classList.add('success-pop');
      }
    }
  </script>
<?php if (!empty($extraScripts) && is_array($extraScripts)): ?>
  <?php foreach ($extraScripts as $scriptSrc): ?>
  <script src="<?php echo htmlspecialchars($scriptSrc, ENT_QUOTES, 'UTF-8'); ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>
</body>
</html>


