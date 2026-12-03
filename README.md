# TokoRapuh

TokoRapuh adalah toko online kecil yang **sengaja dibuat rapuh** untuk seri video
"Belajar Cyber Security dari Nol" di channel I Teach Software Engineering.
Di seri ini, kita belajar **mengenali** celah keamanan di dalam kode, lalu **menutupnya** dengan cara yang benar.

> **Peringatan.** Jalankan TokoRapuh hanya di laptopmu sendiri. Jangan pernah memasangnya di server
> sungguhan atau menaruhnya di internet. Semua port di `docker-compose.yml` hanya terbuka untuk
> `127.0.0.1`, yaitu laptopmu sendiri.
>
> Mengakses sistem milik orang lain tanpa hak adalah tindak pidana (KUHP, UU 1/2023, Pasal 332).
> Kalau ingin berlatih dari sisi penyerang secara legal, pakai lab resmi seperti
> [PortSwigger Web Security Academy](https://portswigger.net/web-security) dan
> [OWASP Juice Shop](https://owasp.org/www-project-juice-shop/).

## Yang perlu disiapkan

- Docker Desktop (Windows, Mac) atau Docker Engine (Linux): https://www.docker.com/products/docker-desktop/

## Menjalankan

Buka terminal di folder ini, lalu ketik:

```
docker compose up -d
```

Pada kali pertama, proses ini butuh beberapa menit. Setelah selesai, buka:

- Toko: http://localhost:8080
- Isi database (Adminer): http://localhost:8081
  (System: MySQL, Server: `db`, Username: `root`, Password: `rapuh123`, Database: `tokorapuh`)

Untuk mematikan: `docker compose down`

Untuk mengulang database dari awal (semua akun dan pesanan baru akan hilang):

```
docker compose down -v
docker compose up -d
```

Ulangi database setiap kali kamu mengubah `init.sql`, karena berkas itu hanya dijalankan saat database pertama kali dibuat.

## Akun latihan

| Nama  | Email                 | Password      | Peran   |
|-------|-----------------------|---------------|---------|
| Budi  | budi@contoh.test      | kucing123     | pembeli |
| Sinta | sinta@contoh.test     | rahasia2024   | pembeli |
| Dito  | dito@contoh.test      | 123456        | pembeli |
| Admin | admin@tokorapuh.test  | admin123      | admin   |

## Uji otomatis

Setiap episode punya uji otomatis. Jalankan dengan perintah berikut, ganti `ks03` dengan kode episodenya:

```
docker compose exec web php uji/jalankan.php ks03
```

Sebelum diperbaiki, sebagian uji memang belum lulus. Setelah perbaikanmu benar, semua uji akan lulus.

## Kode per episode

Branch `main` selalu berisi versi rapuh. Kode sebelum dan sesudah diperbaiki untuk setiap episode
tersimpan di branch tersendiri, sehingga kamu bisa membandingkan kodemu dengan kode di video.
Untuk mengunduhnya, pilih branch di tombol `main` di kiri atas halaman GitHub, lalu klik "Code" dan "Download ZIP".

| Episode | Topik | Sebelum | Sesudah |
|---------|-------|---------|---------|
| KS01 | Menyiapkan lab yang aman dan legal | `main` | - |
| KS02 | HTTP, cookie, dan session: jangan percaya data dari browser | [`ks02-rapuh`](../../tree/ks02-rapuh) | [`ks02-aman`](../../tree/ks02-aman) |
| KS03 | SQL injection: prepared statement dan least privilege | [`ks03-rapuh`](../../tree/ks03-rapuh) | [`ks03-aman`](../../tree/ks03-aman) |
| KS04 | Password hashing: password_hash, password_verify, batas percobaan | [`ks04-rapuh`](../../tree/ks04-rapuh) | [`ks04-aman`](../../tree/ks04-aman) |

## Isi folder

```
app/                 kode aplikasi PHP (otomatis terbaca oleh kotak "web")
  koneksi.php        koneksi database dan session
  index.php          halaman depan
  cari.php           pencarian produk
  produk.php         detail produk dan ulasan
  keranjang.php      keranjang belanja dan pesanan
  login.php          halaman masuk
  daftar.php         pendaftaran akun
  profil.php         profil dan foto pengguna
  admin.php          halaman admin
uji/                 uji otomatis per episode
init.sql             isi awal database
docker-compose.yml   resep kotak Docker
```
