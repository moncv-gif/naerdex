(function () {
  const INITIAL_PRODUCTS = [
    {
      sku: "NX-FA-101",
      name: "Solución Salina Isotónica 0.9% (500 ml)",
      category: "Productos farmacéuticos",
      desc: "Solución estéril intravenosa en bolsa grado hospitalario para hidratación y terapia clínica.",
      status: "Mayoreo y menudeo"
    },
    {
      sku: "NX-FA-108",
      name: "Complejo Multivitamínico + Vitamina C",
      category: "Productos farmacéuticos",
      desc: "Cápsulas de soporte inmunológico y recuperación metabólica en presentación de 60 unidades.",
      status: "Disponible"
    },
    {
      sku: "NX-EQ-204",
      name: "Estetoscopio Clínico Doble Campana",
      category: "Equipo médico y de laboratorio",
      desc: "Acero inoxidable acústico de alta sensibilidad para diagnóstico médico general y cardiología.",
      status: "Disponible"
    },
    {
      sku: "NX-EQ-219",
      name: "Oxímetro de Pulso Digital OLED",
      category: "Equipo médico y de laboratorio",
      desc: "Lectura rápida de saturación SpO2 y frecuencia cardíaca con apagado automático.",
      status: "Mayoreo y menudeo"
    },
    {
      sku: "NX-OR-305",
      name: "Rodillera Articulada con Estabilizadores",
      category: "Productos ortopédicos",
      desc: "Neopreno respirable con bisagras laterales para soporte ligamentario y postoperatorio.",
      status: "Disponible"
    },
    {
      sku: "NX-OR-314",
      name: "Faja Lumbar Ortopédica con Varillas",
      category: "Productos ortopédicos",
      desc: "Doble ajuste elástico de compresión graduada para estabilización dorsal y lumbar.",
      status: "Disponible"
    },
    {
      sku: "NX-VE-402",
      name: "Desparasitante Oral Amplio Espectro",
      category: "Productos veterinarios y para mascotas",
      desc: "Tabletas palatables para control integral de parásitos internos en perros y gatos.",
      status: "Disponible"
    },
    {
      sku: "NX-VE-418",
      name: "Transportadora Rígida Ventilada M",
      category: "Productos veterinarios y para mascotas",
      desc: "Polímero de alta resistencia con puerta metálica segura para traslados veterinarios.",
      status: "Mayoreo y menudeo"
    },
    {
      sku: "NX-EQ-230",
      name: "Microscopio Binocular LED de Laboratorio",
      category: "Equipo médico y de laboratorio",
      desc: "Óptica acromática 40x–1000x con platina mecánica para análisis clínico y bacteriológico.",
      status: "Sobre pedido"
    }
  ];

  let catalogProducts = [...INITIAL_PRODUCTS];
  try {
    const saved = localStorage.getItem("naerdex_catalog_v1");
    if (saved) {
      const parsed = JSON.parse(saved);
      if (Array.isArray(parsed) && parsed.length > 0) {
        catalogProducts = parsed;
      }
    }
  } catch (e) {}

  let activeFilter = "Todos";

  function saveCatalog() {
    try {
      localStorage.setItem("naerdex_catalog_v1", JSON.stringify(catalogProducts));
    } catch (e) {}
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function setCategoryFilter(category) {
    activeFilter = category;
    document.querySelectorAll(".filter-tab").forEach((btn) => {
      const isSelected = btn.getAttribute("data-filter") === category;
      btn.className = isSelected
        ? "filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-primary text-light-on-primary transition-colors duration-state-change"
        : "filter-tab px-gutter-md py-2 rounded-full font-label text-label-lg bg-light-surface-container-low text-light-on-surface-variant hover:bg-ice-band transition-colors duration-state-change";
    });
    renderCatalog();
  }

  function filterAndScroll(category) {
    setCategoryFilter(category);
    const catalog = document.getElementById("catalogo");
    if (catalog) catalog.scrollIntoView({ behavior: "smooth" });
  }

  function renderCatalog() {
    const grid = document.getElementById("catalog-grid");
    const empty = document.getElementById("catalog-empty");
    const searchInput = document.getElementById("catalog-search");
    if (!grid || !empty) return;

    const query = ((searchInput && searchInput.value) || "").toLowerCase().trim();

    const filtered = catalogProducts.filter((item) => {
      const matchesCat = activeFilter === "Todos" || item.category === activeFilter;
      const matchesQuery =
        !query ||
        item.name.toLowerCase().includes(query) ||
        item.sku.toLowerCase().includes(query) ||
        item.desc.toLowerCase().includes(query);
      return matchesCat && matchesQuery;
    });

    grid.innerHTML = "";
    if (filtered.length === 0) {
      empty.hidden = false;
      return;
    }
    empty.hidden = true;

    filtered.forEach((item) => {
      const card = document.createElement("article");
      card.setAttribute("data-component-id", "card-elevated");
      card.setAttribute("data-component-type", "card");
      card.setAttribute("data-component-variant", "elevated");
      card.className =
        "reveal h-full bg-light-surface-container-lowest rounded-md border border-light-outline-variant/40 shadow-[0_12px_32px_-12px_rgba(0,39,67,0.10)] p-gutter-lg flex flex-col gap-gutter-md hover-lift";

      const safeCategory = escapeHtml(item.category);
      const safeName = escapeHtml(item.name);
      const safeSku = escapeHtml(item.sku);
      const safeDesc = escapeHtml(item.desc);
      const safeStatus = escapeHtml(item.status);
      const quoteLabel = (item.name + " (" + item.sku + ")").replace(/'/g, "\\'");

      card.innerHTML =
        '<header class="flex items-start justify-between gap-gutter-sm">' +
          '<div>' +
            '<p class="font-label text-label-sm text-light-secondary uppercase" data-design-text-token="label-sm">' + safeSku + '</p>' +
            '<h3 class="font-title text-title-lg text-light-primary mt-1 text-balance" data-design-text-token="title-lg">' + safeName + '</h3>' +
          '</div>' +
          '<span class="shrink-0 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-design-text-token="label-md">' + safeStatus + '</span>' +
        '</header>' +
        '<p class="font-body text-body-md text-light-on-surface-variant flex-1" data-design-text-token="body-md">' + safeDesc + '</p>' +
        '<footer class="pt-gutter-sm border-t border-light-outline-variant/30 flex items-center justify-between gap-gutter-sm">' +
          '<span class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">' + safeCategory + '</span>' +
          '<button type="button" onclick="openQuoteModal(\'' + item.category.replace(/'/g, "\\'") + '\', \'' + quoteLabel + '\')" class="inline-flex items-center gap-1 px-gutter-md py-1.5 rounded-full bg-ice-band text-light-primary hover:bg-light-primary hover:text-light-on-primary font-label text-label-md transition-colors duration-state-change">' +
            '<span data-design-text-token="label-md">Cotizar</span>' +
          '</button>' +
        '</footer>';
      grid.appendChild(card);
    });

    if (window.naerdexReveal) {
      window.naerdexReveal(grid);
    }
  }

  function openAddProductDrawer() {
    const form = document.getElementById("add-product-form");
    const drawer = document.getElementById("add-product-drawer");
    if (form) form.reset();
    if (drawer && typeof drawer.showModal === "function") drawer.showModal();
    else if (drawer) drawer.setAttribute("open", "open");
  }

  function closeAddProductDrawer() {
    const drawer = document.getElementById("add-product-drawer");
    if (!drawer) return;
    if (typeof drawer.close === "function") drawer.close();
    else drawer.removeAttribute("open");
  }

  function submitNewProduct(event) {
    event.preventDefault();
    const category = document.getElementById("new-prod-category").value;
    const name = document.getElementById("new-prod-name").value.trim();
    const sku = document.getElementById("new-prod-sku").value.trim().toUpperCase();
    const desc = document.getElementById("new-prod-desc").value.trim();

    if (!name || !sku || !desc) return;

    catalogProducts.unshift({
      sku: sku,
      name: name,
      category: category,
      desc: desc,
      status: "Nuevo"
    });
    saveCatalog();
    setCategoryFilter(category);
    closeAddProductDrawer();
  }

  // Expose globals used by inline onclick handlers
  window.setCategoryFilter = setCategoryFilter;
  window.filterAndScroll = filterAndScroll;
  window.renderCatalog = renderCatalog;
  window.openAddProductDrawer = openAddProductDrawer;
  window.closeAddProductDrawer = closeAddProductDrawer;
  window.submitNewProduct = submitNewProduct;

  // Init when catalog exists on page
  if (document.getElementById("catalog-grid")) {
    renderCatalog();
  }
})();