# ☕ Clean Coffee - Website Pemesanan Kopi Online

Project **Laravel** untuk kedai kopi "Clean Coffee" dengan tema **nude formal** (krem, tan, coklat tua).

## ✨ Fitur

**Untuk Pengunjung (tanpa login):**
- Lihat halaman Beranda, Menu, dan Tentang Kami (cerita kedai berdiri sejak 2025)
- Cari & filter menu berdasarkan kategori (Kopi Susu, Kopi Hitam, Non Kopi, Pastry, Snack)
- Tambah menu ke keranjang pesanan
- Checkout dengan 2 metode: **🛵 Dikirim ke alamat** atau **☕ Ambil langsung di kedai** (tanpa ongkir)
- Dapat nomor pesanan setelah checkout berhasil

**Untuk Admin (perlu login):**
- Login khusus admin
- Dashboard ringkasan (total menu, total pesanan, pendapatan, dll)
- CRUD Kategori (tambah/edit/hapus)
- CRUD Menu (tambah/edit/hapus, upload gambar, atur harga & stok)
- Kelola Pesanan (lihat detail, ubah status: pending → diproses → siap diambil/dikirim → selesai)

Akun admin default (dibuat lewat seeder):
```
Email    : admin@cleancoffee.test
Password : admin123
```

---

## 🧰 Persiapan (Prerequisites)

Pastikan sudah terinstall di komputer kamu:
1. **PHP 8.1 atau lebih baru** — cek dengan `php -v`
2. **Composer** — cek dengan `composer -V` (download di https://getcomposer.org)
3. **VSCode** — dengan extension yang disarankan: `PHP Intelephense`, `Laravel Blade Snippets`

---

## 🚀 Cara Menjalankan (Step-by-Step di VSCode)

### 1. Extract file ZIP
Extract `clean-coffee.zip` ke folder pilihanmu, misal `D:\project\clean-coffee`.
> ⚠️ Perhatikan: pastikan setelah extract, file `composer.json` langsung ada di folder utama (bukan di dalam folder lagi). Kalau ada folder dobel, masuk dulu ke folder yang isinya langsung `composer.json`, `app`, `routes`, dll.

### 2. Buka folder di VSCode
`File > Open Folder...` → pilih folder `clean-coffee`

### 3. Buka Terminal di VSCode
Menu `Terminal > New Terminal` (atau `Ctrl + ~`)

### 4. Jalankan perintah berikut satu per satu
```bash
composer install
```
tunggu sampai selesai, baru:
```bash
cp .env.example .env
```
> Di Windows CMD gunakan: `copy .env.example .env`

lalu:
```bash
php artisan key:generate
```
lalu:
```bash
php artisan migrate --seed
```
lalu:
```bash
php artisan storage:link
```
lalu:
```bash
php artisan serve
```

### 5. Buka di browser
```
http://127.0.0.1:8000
```

---

## 🔑 Login sebagai Admin

Buka: **http://127.0.0.1:8000/admin/login**
```
Email    : admin@cleancoffee.test
Password : admin123
```

Menu admin:
- Kelola Kategori: `/admin/categories`
- Kelola Menu: `/admin/products`
- Kelola Pesanan: `/admin/orders`

---

## 🖼️ Cara Tambah Foto Menu
1. Login sebagai admin
2. Buka menu **"☕ Menu"** di sidebar
3. Klik **"Edit"** pada menu yang mau dikasih foto, atau **"+ Tambah Menu"** untuk menu baru
4. Di bagian "Gambar", klik **Choose File**, pilih foto dari komputer
5. Klik **Simpan/Update**

---

## 🐘 Kalau Mau Pakai MySQL / phpMyAdmin (bukan SQLite)
1. Nyalakan **Apache** & **MySQL** di XAMPP
2. Buka `http://localhost/phpmyadmin`, buat database baru misal `clean_coffee`
3. Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clean_coffee
DB_USERNAME=root
DB_PASSWORD=
```
4. Jalankan:
```bash
php artisan config:clear
php artisan migrate --seed
```

---

## 📁 Struktur Penting

```
app/
  Models/            → Model: User, Category, Product, Order, OrderItem
  Http/Controllers/  → Controller publik (toko) & folder Admin/ (CRUD + auth)
routes/web.php       → Semua rute (publik & admin)
resources/views/
  layouts/           → layout publik (app.blade.php) & admin (admin.blade.php)
  home, products, cart, checkout → halaman pengunjung
  admin/, auth/      → halaman admin & login
public/css/style.css → tema nude formal
database/migrations → struktur tabel database
database/seeders    → data awal (admin, kategori, menu contoh)
```

## 🎨 Kustomisasi Tema
Warna nude bisa diganti gampang di `public/css/style.css`, cari bagian:
```css
:root {
    --nude-dark: #4a3728;
    --nude-brown: #7c5c42;
    --nude-tan: #c8a980;
    --nude-light: #e8dcc8;
    --nude-cream: #f7f2e9;
}
```

## ❓ Troubleshooting
- **Error "could not find driver"** → aktifkan extension `pdo_sqlite` di `php.ini`, lalu restart terminal.
- **Gambar menu tidak muncul** → pastikan sudah jalankan `php artisan storage:link`.
- **Error 419 Page Expired** → jalankan `php artisan config:clear`, `php artisan cache:clear`, `php artisan key:generate`, lalu jalankan ulang server.
- **"link already exists" saat storage:link** → itu bukan error, artinya link sudah pernah dibuat sebelumnya, aman diabaikan.

Selamat berjualan kopi! ☕
