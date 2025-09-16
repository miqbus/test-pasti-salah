<?php
$pdo = Database::getConnection();
$groups = $pdo->query('SELECT id, name FROM groups ORDER BY id')->fetchAll();
?>
<section>
  <h2>Tambah Kategori</h2>
  <form method="post" action="/index.php?page=categories&action=create">
    <div class="form-row">
      <label>Group</label>
      <select name="group_id" required>
        <?php foreach ($groups as $g): ?>
          <option value="<?= (int)$g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-row">
      <label>Nama</label>
      <input type="text" name="name" required />
    </div>
    <div class="form-row">
      <label>Slug</label>
      <input type="text" name="slug" required />
    </div>
    <div class="form-actions">
      <button class="btn" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="/index.php?page=categories">Batal</a>
    </div>
  </form>
</section>
