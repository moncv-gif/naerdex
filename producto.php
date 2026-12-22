<?php
$sku = isset($_GET['sku']) ? trim((string)$_GET['sku']) : '';
$name = isset($_GET['name']) ? trim((string)$_GET['name']) : '';
$category = isset($_GET['category']) ? trim((string)$_GET['category']) : '';
$desc = isset($_GET['desc']) ? trim((string)$_GET['desc']) : '';

$allowedCategories = [
  'Productos farmacéuticos',
  'Equipo médico y de laboratorio',
  'Productos ortopédicos',
  'Productos veterinarios y para mascotas',
];
if (!in_array($category, $allowedCategories, true)) {
  $category = 'Productos farmacéuticos';
}

$displayName = $name !== '' ? $name : 'Producto NAERDEX';
$pageTitle = htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') . ' | NAERDEX';
$pageDescription = $desc !== '' ? $desc : 'Consulta detalles y solicita cotización de productos NAERDEX.';
$currentPage = 'producto';
$canonical = 'https://naerdex.com/producto.php';
include 'includes/header.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>

<main class="py-section bg-light-surface">
  <div class="max-w-4xl mx-auto px-gutter-lg">
    <a href="index.php#catalogo" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary mb-gutter-lg reveal">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
      <span>Volver al catálogo</span>
    </a>

    <div class="reveal hover-lift bg-light-surface-container-lowest rounded-lg border border-light-outline-variant/40 shadow-sm p-gutter-xl flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-sm">
        <?php if ($sku !== ''): ?>
          <p class="font-label text-label-md text-light-secondary uppercase"><?php echo e($sku); ?></p>
        <?php endif; ?>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance"><?php echo e($displayName); ?></h1>
        <p class="font-body text-body-md text-light-on-surface-variant"><?php echo e($category); ?></p>
      </div>

      <div class="border-t border-light-outline-variant/30 pt-gutter-lg">
        <h2 class="font-title text-title-lg text-light-primary mb-gutter-sm">Descripción</h2>
        <p class="font-body text-body-lg text-light-on-surface-variant">
          <?php echo $desc !== '' ? e($desc) : 'Solicita una cotización para conocer disponibilidad, presentación y opciones de mayoreo o menudeo para este producto.'; ?>
        </p>
      </div>

      <div class="flex flex-wrap gap-gutter-md pt-gutter-sm">
        <button type="button" onclick="openQuoteModal('<?php echo e($category); ?>', '<?php echo e(trim($displayName . ($sku !== '' ? ' (' . $sku . ')' : ''))); ?>')" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">request_quote</span>
          <span>Solicitar cotización</span>
        </button>
        <a href="index.php#catalogo" class="btn-press inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-ice-band transition-colors duration-state-change">
          Ver más productos
        </a>
      </div>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
