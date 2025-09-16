<section>
  <h2>Tambah Barang</h2>
  <form method="post" action="/index.php?page=items&action=create">
    <div class="form-row">
      <label>Kategori</label>
      <select name="category_id" required>
        <?php foreach (($categories ?? []) as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-row">
      <label>Nama</label>
      <input type="text" name="name" required />
    </div>
    <div class="form-row">
      <label>Merek</label>
      <input type="text" name="brand" />
    </div>
    <div class="form-row">
      <label>Model</label>
      <input type="text" name="model" />
    </div>
    <div class="form-row">
      <label>Serial Number</label>
      <input type="text" name="serial_number" />
    </div>
    <div class="form-row">
      <label>Quantity</label>
      <input type="number" name="quantity" min="1" value="1" />
    </div>
    <div class="form-row">
      <label>Lokasi</label>
      <input type="text" name="location" />
    </div>
    <div class="form-row">
      <label>Catatan</label>
      <textarea name="notes" rows="3"></textarea>
    </div>
    <div class="form-actions">
      <button class="btn" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="/index.php?page=items">Batal</a>
    </div>
  </form>
</section>
