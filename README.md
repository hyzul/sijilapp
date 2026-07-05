# Dashboard Jana Sijil Custom (Laravel)

Jana sijil dalam format **PDF** secara automatik berdasarkan data yang disimpan
dalam pangkalan data. Layout sijil boleh diatur melalui editor drag-and-drop.

## Ciri Utama
- Upload background sijil (JPG/PNG)
- Editor layout drag-drop → atur kedudukan Nama Sijil, Nama Penerima, IC, No. Siri
- Tambah data penerima satu-satu atau bulk paste (CSV format)
- **Jana PDF individu** per rekod atau **jana PDF gabungan** (semua penerima dalam
  satu fail PDF berbilang halaman)
- Pratonton PDF terus dalam browser, muat turun PDF

## Cara Pasang

### 1. Cipta projek Laravel
```bash
composer create-project laravel/laravel sijil-app
cd sijil-app
```

### 2. Salin fail projek ini
Salin semua fail dari folder ini ke dalam projek Laravel:
- `app/` → timpa folder `app/`
- `database/migrations/` → gabungkan ke `database/migrations/`
- `resources/views/` → timpa folder `resources/views/`
- `routes/web.php` → timpa `routes/web.php`

### 3. Pasang pakej
```bash
# Intervention Image — lukis teks di atas background sijil
composer require intervention/image

# DomPDF — tukar HTML/imej kepada PDF
composer require barryvdh/laravel-dompdf
```

> Pastikan extension PHP **GD** atau **Imagick** diaktifkan dalam `php.ini`.

### 4. Konfigurasi .env
```env
DB_CONNECTION=mysql
DB_DATABASE=sijil_app
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan migration dan symlink
```bash
php artisan migrate
php artisan storage:link
```

### 6. (Pilihan) Tetapan DomPDF
Publish config jika perlu laras tetapan:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```
Edit `config/dompdf.php` — untuk sijil bersaiz besar, naikkan limit memori:
```php
'options' => [
    'memory_limit' => '512M',
    'enable_php'   => false,
],
```

### 7. Jalankan server
```bash
php artisan serve
# Buka http://localhost:8000
```

## Alur Kerja

1. **Template & Layout** → Upload gambar background → Editor drag-drop → atur posisi
   label (warna kuning = teks tetap seperti "SIJIL PENYERTAAN", biru = data penerima)

2. **Data Sijil** → Tambah rekod penerima (nama, ic, no siri)

3. **Jana PDF**:
   - Butang **Jana PDF** pada baris rekod → jana satu sijil, pratonton terus dalam browser
   - **Jana PDF Individu (Pukal)** → jana semua rekod dalam template pilihan
   - **Jana & Muat Turun PDF Gabungan** → semua sijil dalam **satu fail PDF**
     berbilang halaman, terus dimuat turun

## Nota Teknikal
- Proses penjanaan: Intervention Image lukis teks di atas background → encode PNG
  sebagai base64 → DomPDF render ke PDF. Kedudukan teks 100% ikut koordinat yang
  ditetapkan dalam editor.
- Fail PDF disimpan di `storage/app/public/generated/`.
- Untuk fon Melayu atau fon khas: letak fail `.ttf` di `resources/fonts/` dan
  nyahkomen baris `$font->filename(...)` dalam `CertificateGenerator.php`.
- Jana pukal ratusan rekod → tambah job queue:
  `php artisan queue:work`
