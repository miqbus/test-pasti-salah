<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/layout.php';

$pdo = Database::getConnection();

$categorySlug = $_GET['category'] ?? '';
$subSlug = $_GET['sub'] ?? '';

// Default: first category & subcategory
if ($categorySlug === '' || $subSlug === '') {
    $firstCat = $pdo->query('SELECT slug FROM categories ORDER BY id LIMIT 1')->fetchColumn();
    if ($firstCat) {
        $firstSubStmt = $pdo->prepare('SELECT slug FROM subcategories s JOIN categories c ON c.id = s.category_id WHERE c.slug = ? ORDER BY s.id LIMIT 1');
        $firstSubStmt->execute([$firstCat]);
        $firstSub = $firstSubStmt->fetchColumn();
        if ($firstSub) {
            header('Location: index.php?category=' . urlencode($firstCat) . '&sub=' . urlencode($firstSub));
            exit;
        }
    }
}

// Resolve IDs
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

// Fetch items for listing
$itemsStmt = $pdo->prepare('SELECT i.id, i.item_name, i.brand, i.model, i.serial_number, i.location, i.purchase_date, i.notes FROM items i WHERE i.category_id = ? AND i.subcategory_id = ? ORDER BY i.id DESC');
$itemsStmt->execute([$category['id'], $subcategory['id']]);
$items = $itemsStmt->fetchAll();

$addUrl = 'add.php?category=' . urlencode($categorySlug) . '&sub=' . urlencode($subSlug);

ob_start();
?>
<div class="card">
  <div class="toolbar">
    <div><strong><?php echo htmlspecialchars($category['name']); ?></strong> / <?php echo htmlspecialchars(ucfirst($subcategory['name'])); ?></div>
    <div class="spacer"></div>
    <a class="button" href="<?php echo $addUrl; ?>">+ Tambah Barang</a>
  </div>

  <?php if (empty($items)): ?>
    <p class="muted">Belum ada data. Klik "Tambah Barang" untuk menambahkan.</p>
  <?php else: ?>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>Brand</th>
            <th>Model</th>
            <th>SN</th>
            <th>Lokasi</th>
            <th>Tanggal Beli</th>
            <th>Catatan</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $row): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['item_name']); ?></td>
            <td><?php echo htmlspecialchars($row['brand'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['model'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['serial_number'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['location'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['purchase_date'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($row['notes'] ?? ''); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
renderLayout('Inventory - ' . $category['name'] . ' / ' . ucfirst($subcategory['name']), $content, $categorySlug, $subSlug);

