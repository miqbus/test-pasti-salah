## Inventory Pelabuhan (PHP + MySQL)

Aplikasi sederhana untuk manajemen inventaris pelabuhan dengan kategori CCTV, Hardware, dan Networking. Sidebar berada di kiri, dengan daftar subkategori dan fitur tambah barang serta daftar barang.

### Fitur
- Sidebar kiri dengan kategori dan subkategori
- Daftar barang per subkategori
- Form tambah barang
- Penyimpanan data menggunakan MySQL (PDO)

### Struktur Proyek
```
/public          # Entry point web (index.php)
/includes        # Konfigurasi, koneksi DB, utilitas
/pages           # Halaman list & form tambah
/assets          # CSS
```

### Persiapan Database
1. Buat database, contoh: `inventory_pelabuhan`
2. Import `schema.sql`
3. Edit kredensial database di `includes/config.php`

### Menjalankan Aplikasi (dev)
- Via PHP built-in server:
```
php -S 0.0.0.0:8000 -t public
```
Lalu buka `http://localhost:8000`

### Catatan
- Aplikasi sederhana tanpa autentikasi.
- Sesuaikan field form sesuai kebutuhan.

