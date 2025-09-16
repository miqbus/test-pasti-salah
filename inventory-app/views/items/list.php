<?php
$filter = $_GET['filter'] ?? null;
$pdo = Database::getConnection();
if ($filter) {
  $stmt = $pdo->prepare('SELECT i.id, i.name, i.brand, i.model, i.quantity, c.name as category_name FROM items i JOIN categories c ON i.category_id = c.id WHERE c.slug = ? ORDER BY i.created_at DESC');
  $stmt->execute([$filter]);
  $items = $stmt->fetchAll();
} else {
  $items = $pdo->query('SELECT i.id, i.name, i.brand, i.model, i.quantity, c.name as category_name FROM items i JOIN categories c ON i.category_id = c.id ORDER BY i.created_at DESC')->fetchAll();
}
?>
<section>
  <div class="header-row">
    <h2>Barang</h2>
    <a class="btn" href="/index.php?page=items&action=new">Tambah Barang</a>
  </div>
  <?php if ($filter): ?>
    <p>Filter kategori: <strong><?= htmlspecialchars($filter) ?></strong></p>
  <?php endif; ?>
  <table class="table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Merek</th>
        <th>Model</th>
        <th>Kategori</th>
        <th>Qty</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($items ?? []) as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['name']) ?></td>
        <td><?= htmlspecialchars($it['brand'] ?? '-') ?></td>
        <td><?= htmlspecialchars($it['model'] ?? '-') ?></td>
        <td><?= htmlspecialchars($it['category_name']) ?></td>
        <td><?= (int)$it['quantity'] ?></td>
        <td>
          <a class="btn btn-danger" href="/index.php?page=items&action=delete&id=<?= (int)$it['id'] ?>" onclick="return confirm('Hapus barang ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
