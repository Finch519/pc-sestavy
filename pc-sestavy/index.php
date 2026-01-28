<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/src/Pc.php';
require_once __DIR__ . '/src/PcFactory.php';
require_once __DIR__ . '/src/PcRepository.php';

$pcsFile = __DIR__ . '/pcs.csv';
$brandsFile = __DIR__ . '/brands.csv';
$storageTypesFile = __DIR__ . '/storage_types.csv';

/**
 * Base URL pro správné cesty v podsložce /pc-sestavy
 */
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($baseUrl === '.' || $baseUrl === '/') $baseUrl = '';

function e(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function norm(string $s): string {
  $s = trim($s);
  return preg_replace('/^\xEF\xBB\xBF/', '', $s);
}

/**
 * Kategorie tak, aby seděly na checkboxy a JS filtr.
 */
function catFromName(string $name): string {
  $n = mb_strtolower($name);
  if (str_contains($n, 'herní')) return 'Herní';
  if (str_contains($n, 'workstation') || str_contains($n, 'pracovní stanice')) return 'Workstation';
  if (str_contains($n, 'kancelář')) return 'Kancelářské';
  if (str_contains($n, 'domácí')) return 'Domácí';
  return 'Ostatní';
}

/**
 * Načte číselník z CSV a vrátí mapu: id => název.
 * Poradí si s ; i , a s BOM.
 *
 * @return array<int, string>
 */
function loadLookup(string $path): array {
  if (!is_file($path) || ($h = fopen($path, 'r')) === false) return [];

  $firstLine = fgets($h);
  if ($firstLine === false) { fclose($h); return []; }

  $delim = str_contains($firstLine, ';') ? ';' : ',';
  rewind($h);

  $header = fgetcsv($h, 0, $delim);
  $header = array_map(fn($x) => norm((string)$x), $header ?: []);

  $map = [];
  while (($row = fgetcsv($h, 0, $delim)) !== false) {
    $row = array_map('trim', $row);
    $assoc = array_combine($header, $row) ?: [];

    $id = (int)trim((string)($assoc['id'] ?? $assoc['ID'] ?? '0'));
    $name = trim((string)($assoc['brand'] ?? $assoc['name'] ?? $assoc['Brand'] ?? $assoc['Name'] ?? ''));

    if ($id > 0 && $name !== '') $map[$id] = $name;
  }

  fclose($h);
  return $map;
}

/**
 * Najde obrázek podle ID v images/ (podporuje webp/jpg/jpeg/png).
 * Vrací URL (správně i v podsložce).
 */
function findImageUrl(string $id, string $baseUrl): string {
  $dirFs = __DIR__ . '/images';

  $candidates = [
    "{$id}.webp",
    "{$id}.jpg",
    "{$id}.jpeg",
    "{$id}.png",
  ];

  foreach ($candidates as $file) {
    if (is_file($dirFs . '/' . $file)) {
      return $baseUrl . '/images/' . rawurlencode($file);
    }
  }

  $placeholders = ['placeholder.webp', 'placeholder.png', 'placeholder.jpg', 'placeholder.jpeg'];
  foreach ($placeholders as $ph) {
    if (is_file($dirFs . '/' . $ph)) {
      return $baseUrl . '/images/' . rawurlencode($ph);
    }
  }

  return '';
}

$brandMap = loadLookup($brandsFile);
$storageMap = loadLookup($storageTypesFile);

$data = [];
$loadError = '';

try {
  $repo = new PcRepository(new PcFactory());
  $pcs = $repo->loadFromCsv($pcsFile);

  foreach ($pcs as $pcObj) {
    $gpuBrand = $brandMap[$pcObj->gpuBrandId()] ?? '';
    $cpuBrand = $brandMap[$pcObj->cpuBrandId()] ?? '';
    $storageType = $storageMap[$pcObj->storageTypeId()] ?? '';

    $cat = catFromName($pcObj->name());
    $img = findImageUrl($pcObj->id(), $baseUrl);

    // text pro hledání (JS používá data-text)
    $text = mb_strtolower(
      $pcObj->name() . ' ' .
      $pcObj->description() . ' ' .
      $cpuBrand . ' ' . $pcObj->cpuSeries() . ' ' .
      $gpuBrand . ' ' . $pcObj->gpuSeries() . ' ' .
      $storageType . ' ' . $pcObj->storageCapacity() . ' ' .
      $cat
    );

    $data[] = [
      'id' => $pcObj->id(),
      'name' => $pcObj->name(),
      'desc' => $pcObj->description(),
      'price' => $pcObj->price(),
      'category' => $cat,
      'img' => $img,
      'cpu' => trim($cpuBrand . ' ' . $pcObj->cpuSeries()),
      'gpu' => trim($gpuBrand . ' ' . $pcObj->gpuSeries()),
      'disk' => trim($storageType . ' — ' . $pcObj->storageCapacity()),
      'text' => $text,
    ];
  }
} catch (Throwable $e) {
  $loadError = $e->getMessage();
  $data = [];
}

$maxPrice = max(array_map(fn($x) => (int)($x['price'] ?? 0), $data)) ?: 100000;
?>
<!doctype html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PC sestavy</title>
  <link rel="stylesheet" href="<?= e($baseUrl) ?>/style.css?v=4">
</head>
<body>

<div class="layout">
  <aside class="sidebar">
    <h1>PC sestavy</h1>
    <p class="muted">Filtruj podle ceny a hledej v parametrech.</p>

    <?php if ($loadError !== ''): ?>
      <div style="padding:10px;border:1px solid rgba(255,0,0,.3);border-radius:12px;margin:10px 0;">
        <b>Chyba načítání:</b> <?= e($loadError) ?>
      </div>
    <?php endif; ?>

    <div class="sb-block">
      <div class="sb-label">MAX CENA: <span id="maxPriceLabel"></span> Kč</div>
      <input id="maxPrice" type="range" min="0" max="<?= (int)$maxPrice ?>" value="<?= (int)$maxPrice ?>" step="1000">
      <div class="range-row">
        <span>0</span>
        <span><?= number_format((int)$maxPrice, 0, ',', ' ') ?></span>
      </div>
    </div>

    <div class="sb-block">
      <div class="sb-label">HLEDÁNÍ</div>
      <input id="search" class="input" placeholder="Název, CPU, GPU, disk...">
    </div>

    <button id="reset" class="btn" type="button">Reset</button>

    <div class="sb-block">
      <div class="sb-label">KATEGORIE</div>
      <label class="check"><input type="checkbox" class="cat" value="Herní" checked> Herní</label>
      <label class="check"><input type="checkbox" class="cat" value="Workstation" checked> Workstation</label>
      <label class="check"><input type="checkbox" class="cat" value="Kancelářské" checked> Kancelářské</label>
      <label class="check"><input type="checkbox" class="cat" value="Domácí" checked> Domácí</label>
      <label class="check"><input type="checkbox" class="cat" value="Ostatní" checked> Ostatní</label>
    </div>
  </aside>

  <main class="main">
    <div class="bar">
      <div><b><span id="count"></span></b> výsledků</div>
      <div class="bar-right">
        <label for="sort">Seřadit:</label>
        <select id="sort" class="input" style="width:auto;">
          <option value="priceAsc">Cena ↑</option>
          <option value="priceDesc">Cena ↓</option>
          <option value="nameAsc">Název A–Z</option>
          <option value="nameDesc">Název Z–A</option>
        </select>
      </div>
    </div>

    <section id="grid" class="grid">
      <?php foreach ($data as $pc): ?>
        <article class="card"
          data-price="<?= (int)$pc['price'] ?>"
          data-category="<?= e($pc['category']) ?>"
          data-text="<?= e($pc['text']) ?>">

          <div class="card-media">
            <?php if ($pc['img'] !== ''): ?>
              <img class="preview" src="<?= e($pc['img']) ?>" alt="<?= e($pc['name']) ?>" loading="lazy">
            <?php else: ?>
              <div style="display:flex;align-items:center;justify-content:center;height:100%;opacity:.6;">
                Bez obrázku
              </div>
            <?php endif; ?>
          </div>

          <div class="card-body">
            <h3 class="card-title"><?= e($pc['name']) ?></h3>
            <div class="pills">
              <span class="pill"><?= e($pc['category']) ?></span>
              <span class="pill"><?= e($pc['disk']) ?></span>
            </div>

            <p class="card-desc"><?= e($pc['desc']) ?></p>

            <div class="specs">
              <div><b>CPU:</b> <?= e($pc['cpu']) ?></div>
              <div><b>GPU:</b> <?= e($pc['gpu']) ?></div>
            </div>

            <div class="card-foot">
              <div class="price"><?= number_format((int)$pc['price'], 0, ',', ' ') ?> Kč</div>
              <button class="buy" type="button">Koupit</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  </main>
</div>

<!-- Lightbox (sedí na tvůj script.js: #lightbox + #lightboxImg) -->
<div id="lightbox" class="lightbox" aria-hidden="true">
  <img id="lightboxImg" src="" alt="">
</div>

<script src="<?= e($baseUrl) ?>/script.js?v=4"></script>
</body>
</html>
