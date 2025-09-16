<section>
  <div class="header-row">
    <h2>Kategori</h2>
    <a class="btn" href="/index.php?page=categories&action=new">Tambah Kategori</a>
  </div>
  <table class="table">
    <thead>
      <tr>
        <th>Group</th>
        <th>Nama</th>
        <th>Slug</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (($categories ?? []) as $cat): ?>
      <tr>
        <td><?= htmlspecialchars($cat['group_name']) ?></td>
        <td><?= htmlspecialchars($cat['name']) ?></td>
        <td><?= htmlspecialchars($cat['slug']) ?></td>
        <td>
          <a class="btn btn-danger" href="/index.php?page=categories&action=delete&id=<?= (int)$cat['id'] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
