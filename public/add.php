<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

$pdo = Database::getConnection();

$categorySlug = $_GET['category'] ?? '';
$subSlug = $_GET['sub'] ?? '';

$catStmt = $pdo->prepare('SELECT id, name FROM categories WHERE slug = ?');
$catStmt->execute([$categorySlug]);
$category = $catStmt->fetch();

$subStmt = $pdo->prepare('SELECT id, name FROM subcategories WHERE slug = ?');
$subStmt->execute([$subSlug]);
$subcategory = $subStmt->fetch();

if (!$category || !$subcategory) {
    http_response_code(404);
    renderLayout('Tidak ditemukan', '<div class="card"><h1>Halaman tidak ditemukan</h1><p class="muted">Kategori atau subkategori tidak valid.</p></div>');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemName = trim($_POST['item_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $serial = trim($_POST['serial_number'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $purchaseDate = trim($_POST['purchase_date'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if ($itemName === '') {
        $errors[] = 'Nama barang wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO items (category_id, subcategory_id, item_name, brand, model, serial_number, location, purchase_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $dateVal = $purchaseDate !== '' ? $purchaseDate : null;
        $stmt->execute([
            $category['id'],
            $subcategory['id'],
            $itemName,
            $brand !== '' ? $brand : null,
            $model !== '' ? $model : null,
            $serial !== '' ? $serial : null,
            $location !== '' ? $location : null,
            $dateVal,
            $notes !== '' ? $notes : null,
        ]);

        header('Location: index.php?category=' . urlencode($categorySlug) . '&sub=' . urlencode($subSlug));
        exit;
    }
}

ob_start();
?>
<div class="card">
  <div class="toolbar">
    <div><strong>Tambah Barang</strong> — <?php echo htmlspecialchars($category['name'] . ' / ' . ucfirst($subcategory['name'])); ?></div>
    <div class="spacer"></div>
    <a class="button secondary" href="index.php?category=<?php echo urlencode($categorySlug); ?>&sub=<?php echo urlencode($subSlug); ?>">Kembali</a>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="muted" style="color:#b91c1c">• <?php echo implode('<br>• ', array_map('htmlspecialchars', $errors)); ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="row">
      <div class="field">
        <label>Nama Barang</label>
        <input type="text" name="item_name" required>
      </div>
      <div class="field">
        <label>Brand</label>
        <input type="text" name="brand">
      </div>
      <div class="field">
        <label>Model</label>
        <input type="text" name="model">
      </div>
      <div class="field">
        <label>Serial Number</label>
        <input type="text" name="serial_number">
      </div>
      <div class="field">
        <label>Lokasi</label>
        <input type="text" name="location">
      </div>
      <div class="field">
        <label>Tanggal Beli</label>
        <input type="date" name="purchase_date">
      </div>
      <div class="field" style="grid-column: 1 / -1;">
        <label>Catatan</label>
        <textarea name="notes"></textarea>
      </div>
    </div>
    <div class="toolbar" style="margin-top:12px;">
      <div class="spacer"></div>
      <button class="button" type="submit">Simpan</button>
    </div>
  </form>
</div>
<?php
$content = ob_get_clean();
renderLayout('Tambah Barang - ' . $category['name'] . ' / ' . ucfirst($subcategory['name']), $content, $categorySlug, $subSlug);

