<?php
$pageTitle = 'Blog | NAERDEX';
$pageDescription = 'Novedades y artículos de NAERDEX sobre salud, equipo médico, ortopedia y cuidado veterinario.';
$currentPage = 'blog';
$canonical = 'https://naerdex.com/pages/blog.php';
$base = '../';
include __DIR__ . '/../includes/header.php';
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-col gap-gutter-md reveal">
      <span class="font-label text-label-md text-light-secondary uppercase">Blog</span>
      <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">Novedades y recursos</h1>
      <p class="font-body text-body-lg text-light-on-surface-variant">Próximamente compartiremos guías y novedades sobre nuestras cuatro líneas de productos.</p>
    </div>

    <div class="reveal hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 p-gutter-xl shadow-sm flex flex-col items-start gap-gutter-md">
      <span class="material-symbols-outlined text-light-secondary text-display-lg-mobile" aria-hidden="true">article</span>
      <div>
        <h2 class="font-headline text-headline-md text-light-primary">Estamos preparando contenido útil</h2>
        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Mientras tanto, puedes explorar el catálogo y solicitar cotizaciones para clínicas, farmacias o uso personal.</p>
      </div>
      <a href="../index.php#catalogo" class="btn-press inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">Ir al catálogo</a>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>


