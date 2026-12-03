# Inventaris Warkop Cipta Rasa

Website inventaris bahan untuk Warkop Cipta Rasa: mencatat menu terjual, memantau stok, menyusun daftar belanja, dan menyiapkan pesan WhatsApp ke supplier. Tampilan menyesuaikan HP, tablet, dan laptop.

Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS 4.

## Menjalankan

1. Nyalakan MySQL dan buat basis data `warkop_cipta_rasa`.
2. `composer install` dan `npm install`
3. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
4. `php artisan migrate --seed`
5. `npm run build`
6. `php artisan serve`, buka http://localhost:8000

Agar bisa dibuka dari HP di Wi-Fi yang sama: `php artisan serve --host=0.0.0.0`, lalu buka `http://<IP laptop>:8000`.

Akun contoh (ganti sandinya sebelum dipakai sungguhan): `pemilik` / `warkop123` dan `pegawai` / `pegawai123`.

## Pengujian

`php artisan test` memakai SQLite di memori. `tests/Feature/KasusUjiTest.php` berisi TC-01 sampai TC-17.

## Struktur

| Lokasi | Isi |
|---|---|
| `app/Services/StokService.php` | Satu-satunya pintu perubahan stok |
| `app/Services/PesananService.php` | Pesan WhatsApp dan alur status pesanan |
| `app/Enums/StatusStok.php` | Aturan Habis, Menipis, Cukup |
| `app/Http/Middleware` | Hak akses pemilik, akun aktif, balasan untuk panel |
| `resources/views` | Halaman; `x-panel` tampil sebagai pop-up atau halaman penuh |
| `resources/js` | Panel, pratinjau stok, pesan WhatsApp |

Stok = stok awal + masuk − keluar ± penyesuaian. Menyiapkan pesan tidak mengubah stok; stok bertambah saat barang diterima. Menghapus supplier menghapus nama, nomor, dan isi pesannya, sedangkan riwayat pesanan tetap tersimpan.
