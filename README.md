# Inventaris Warkop Cipta Rasa

Aplikasi web untuk mencatat pemakaian bahan, memantau stok, dan mengelola pembelian dari supplier. Pemilik dan pegawai bisa mencatat menu terjual dari HP, tablet, atau laptop. Stok bahan otomatis berkurang sesuai resep dan jumlah porsi yang dicatat.

## Fitur dan hak akses

| Fitur | Pemilik | Pegawai |
| --- | --- | --- |
| Melihat ringkasan di Beranda serta stok dan rincian bahan | ✓ | ✓ |
| Mencatat menu terjual, bahan masuk, dan pemakaian langsung | ✓ | ✓ |
| Mencatat jumlah barang yang diterima dari pesanan | ✓ | ✓ |
| Mengelola bahan, satuan, stok minimum, menu, resep per porsi, dan supplier | ✓ | |
| Menyesuaikan stok dengan alasan, misalnya karena selisih hitung fisik | ✓ | |
| Membuka daftar belanja, menyiapkan pesan WhatsApp, menandai pesanan, dan membatalkannya | ✓ | |
| Menyaring riwayat transaksi berdasarkan jenis dan tanggal | ✓ | |
| Mengunduh CSV stok, daftar belanja, pesanan, menu terjual, dan transaksi stok | ✓ | |
| Membuat akun pegawai, mengganti kata sandi, dan mengubah status aktifnya | ✓ | |

## Cara kerja stok dan pembelian

Stok terkini dihitung dari stok awal ditambah bahan masuk, dikurangi bahan yang terpakai, lalu ditambah atau dikurangi sesuai penyesuaian. Jika stok salah satu bahan kurang saat mencatat menu terjual, seluruh pencatatan menu tersebut ditolak.

| Status | Kondisi |
| --- | --- |
| **Habis** | Stok nol atau kurang |
| **Menipis** | Stok di atas nol dan paling banyak sebesar stok minimum |
| **Cukup** | Stok di atas stok minimum |

1. Buka **Daftar belanja**. Bahan berstatus **Habis** atau **Menipis** dikelompokkan menurut supplier.
2. Pilih bahan dan isi jumlahnya. Periksa tanggal dibutuhkan dan isi pesan, lalu pilih **Buka WhatsApp**. Aplikasi menyimpan pesanan dengan status **Disiapkan**. Tekan **Kirim** di WhatsApp untuk mengirim pesan.
3. Setelah pesan dikirim, buka **Pesanan** dan pilih **Tandai sudah dipesan**.
4. Saat barang datang, buka **Terima barang** dan masukkan jumlah yang benar-benar diterima. Aplikasi menandai pesanan sebagai **Diterima** dan menambahkan jumlah tersebut ke stok.

Pemilik dapat membatalkan pesanan berstatus **Disiapkan** atau **Sudah dipesan**. Jika supplier dihapus, aplikasi menghapus nama, nomor WhatsApp, dan teks pesannya sambil menyimpan riwayat pesanan.

## Menjalankan secara lokal

Proyek menggunakan Laravel 12, MySQL, Blade, Tailwind CSS 4, JavaScript, dan Vite 7. Contoh perintah di bawah menggunakan PowerShell.

### Prasyarat

- Git dan Composer 2.
- PHP 8.3 atau lebih baru untuk instalasi lengkap sesuai [composer.lock](composer.lock). Jika memakai PHP 8.2 untuk mencoba aplikasi saja, gunakan `composer install --no-dev` pada langkah instalasi.
- Ekstensi PHP `pdo_mysql` untuk MySQL dan `pdo_sqlite` untuk pengujian.
- MySQL yang sedang berjalan dan akun yang bisa mengakses basis data proyek serta membuat tabel.
- Node.js 20.19+ pada seri 20, atau 22.12+ dan npm.

### Instalasi

1. Clone repo dan masuk ke folder proyek. Kalau folder proyek sudah ada, buka PowerShell langsung di folder tersebut.

   ```powershell
   git clone https://github.com/AlviChoirudin/warkop-cipta-rasa.git
   cd warkop-cipta-rasa
   ```

2. Pasang dependensi dan buat konfigurasi lokal dari templat.

   ```powershell
   composer install
   npm ci
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
       php artisan key:generate
   }
   ```

   Jika `.env` sudah ada dan `APP_KEY` masih kosong, jalankan `php artisan key:generate`. Simpan konfigurasi lokal dan kredensial di `.env`, yang diabaikan Git.

3. Buat basis data kosong di MySQL melalui klien MySQL atau phpMyAdmin.

   ```sql
   CREATE DATABASE warkop_cipta_rasa CHARACTER SET utf8mb4;
   ```

   Sesuaikan pengaturan di `.env` dengan MySQL di komputer kamu. Contoh ini memakai akun lokal `root` dengan kata sandi kosong.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=warkop_cipta_rasa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat tabel dan isi data demo pada basis data kosong, lalu build aset dan jalankan aplikasi.

   ```powershell
   php artisan migrate --seed
   npm run build
   php artisan serve
   ```

   Buka [http://localhost:8000](http://localhost:8000).

### Akun demo

Seeder mengisi akun, bahan, menu, resep, supplier, transaksi stok, dan pesanan contoh.

| Peran | Username | Kata sandi |
| --- | --- | --- |
| Pemilik | `pemilik` | `warkop123` |
| Pegawai | `pegawai` | `pegawai123` |

Gunakan akun dan nomor WhatsApp contoh untuk demo lokal. Ganti kata sandi melalui **Lainnya → Akun pegawai** dan perbarui nomor supplier sebelum aplikasi dipakai untuk operasional.

### Pengembangan

- Untuk melihat perubahan CSS dan JavaScript selama mengedit, biarkan `php artisan serve` berjalan dan buka terminal lain untuk menjalankan `npm run dev`.
- Untuk demo dari HP di Wi-Fi yang sama, jalankan server dengan `php artisan serve --host=0.0.0.0` dan buka `http://<IP-komputer>:8000` di HP. Di Windows, gunakan `ipconfig` untuk melihat alamat IPv4 adaptor Wi-Fi.
- Jika PowerShell memblokir `npm.ps1`, gunakan `npm.cmd`, misalnya `npm.cmd ci` dan `npm.cmd run build`.
- Jika muncul pesan `Vite manifest not found`, jalankan `npm run build` dari folder proyek.
- Jika Vite gagal memuat `vite.config.js` karena izin akses folder, coba `npm run build -- --configLoader runner`.

## Deploy ke Vercel lewat GitHub

Vercel membangun aplikasi dari `Dockerfile.vercel`. Stok, akun, dan sesi login memakai MySQL online. Mulai dengan basis data kosong jika aplikasi dipakai untuk demo.

1. Buat layanan MySQL online, misalnya [Aiven for MySQL](https://aiven.io/docs/products/mysql/get-started). Siapkan host, port, nama basis data, pengguna, dan kata sandinya.
2. Salin `.env.example` menjadi `.env.production`. Isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan kredensial MySQL online. Gunakan `APP_ENV=production` dan `APP_DEBUG=false`. Jika penyedia memberi sertifikat CA publik, simpan sebagai `certs/mysql-ca.pem` dan isi `MYSQL_ATTR_SSL_CA` dengan path absolut file tersebut di komputer kamu.
3. Buat kunci aplikasi untuk Vercel dengan `php artisan key:generate --show`. Simpan hasilnya sebagai `APP_KEY` di `.env.production`. Setelah memastikan file tersebut menunjuk ke basis data online yang benar, buat tabel dan buka Tinker.

   ```powershell
   php artisan migrate --env=production --force
   php artisan tinker --env=production
   ```

   Untuk basis data kosong, jalankan perintah berikut di Tinker untuk membuat akun pemilik. Simpan kata sandi yang tampil di terminal.

   ```php
   $sandi = \Illuminate\Support\Str::random(24);
   \App\Models\Pengguna::create(['username' => 'pemilik', 'nama' => 'Pemilik', 'peran' => 'pemilik', 'password_hash' => $sandi]);
   $sandi
   exit
   ```

4. Commit dan push konfigurasi deploy ke GitHub. Sertakan hanya sertifikat CA publik jika dipakai. File `.env.production` berisi rahasia dan sudah diabaikan Git.
5. Di [Vercel New Project](https://vercel.com/new), masuk lewat GitHub dan import repo ini. Gunakan preset **Container** dan direktori root repo. Tambahkan `APP_KEY` dan variabel `DB_*` dari langkah sebelumnya ke **Production**. Jika memakai CA, tambahkan `MYSQL_ATTR_SSL_CA=/app/certs/mysql-ca.pem`. Isi `APP_URL` dengan alamat HTTPS proyek.
6. Klik **Deploy**, lalu buka `/masuk` dan login sebagai pemilik. Kalau `APP_URL` baru diketahui setelah deploy pertama, isi nilai yang benar lalu pilih **Redeploy**. Push berikutnya ke branch produksi akan memicu deploy otomatis.

## Pengujian

Setelah instalasi lengkap dan build aset, jalankan pengujian fitur berikut. Konfigurasi di [phpunit.xml](phpunit.xml) memakai SQLite di memori.

```powershell
php artisan test
```

- [`KasusUjiTest.php`](tests/Feature/KasusUjiTest.php) menjalankan TC-01 sampai TC-17, termasuk batas stok minimum, pengurangan bahan sesuai resep, alur pesanan, hak akses, dan ekspor CSV.
- [`HalamanTest.php`](tests/Feature/HalamanTest.php) menguji halaman penuh dan panel, pengelolaan data, serta akun pegawai yang dinonaktifkan.

Untuk menjalankan kedua kelas pengujian proyek secara khusus, gunakan `php artisan test --filter 'HalamanTest|KasusUjiTest'`.

## Struktur proyek

| Lokasi | Isi |
| --- | --- |
| [`routes/web.php`](routes/web.php) | Rute halaman dan pembatasan akses menurut peran |
| [`app/Http/`](app/Http) | Controller, pemeriksaan akun aktif, hak akses pemilik, dan respons panel |
| [`app/Services/StokService.php`](app/Services/StokService.php) | Validasi dan pencatatan perubahan stok |
| [`app/Services/PesananService.php`](app/Services/PesananService.php) | Teks WhatsApp, perubahan status pesanan, dan penerimaan barang |
| [`app/Models/`](app/Models) dan [`app/Enums/`](app/Enums) | Model data, perhitungan stok, serta status dan jenis transaksi |
| [`resources/`](resources) | Tampilan Blade, komponen panel, CSS, dan JavaScript |
| [`database/`](database) | Migrasi tabel dan seeder data demo |
| [`tests/Feature/`](tests/Feature) | Pengujian fitur aplikasi |
