# CELS — Campus External Learning System

CELS adalah aplikasi pengelolaan program Pembelajaran di Luar Kampus (PDLK) yang menghubungkan perguruan tinggi dan mahasiswa. Aplikasi dibangun menggunakan Laravel.

## Kebutuhan

- PHP sesuai versi pada `composer.json` beserta ekstensi Laravel yang dibutuhkan.
- Composer.
- Node.js dan npm.
- Database yang didukung konfigurasi Laravel (SQLite, MySQL, atau PostgreSQL).

## Instalasi lokal

1. Ekstrak ZIP dan masuk ke folder proyek.
2. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi lokal:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pada Windows, salin `.env.example` menjadi `.env` secara manual jika perintah `cp` tidak tersedia.

4. Atur koneksi database pada `.env`, lalu jalankan:

   ```bash
   php artisan migrate --seed
   ```

5. Kompilasi aset dan jalankan aplikasi:

   ```bash
   npm run build
   php artisan serve
   ```

6. Buka alamat lokal yang ditampilkan oleh `php artisan serve`.

## Model bisnis dan paket layanan

CELS menggunakan model SaaS freemium untuk perguruan tinggi di wilayah Sumatera. Mahasiswa menggunakan fitur pencarian program dan pendaftaran secara gratis. Kampus dapat memakai Paket Gratis dengan maksimal 3 lowongan aktif atau meningkatkan ke Premium. Masa uji coba Premium untuk kampus yang disetujui berlangsung 90 hari dan hanya diberikan satu kali per kampus. Setelah uji coba atau langganan berakhir, kampus tetap dapat memakai fitur Paket Gratis selama status kampus aktif.

Paket Premium Semester sebesar Rp500.000 berlaku 6 bulan, sedangkan Premium Tahunan sebesar Rp1.000.000 berlaku 12 bulan. Pembayaran diproses melalui Midtrans dan akses Premium hanya aktif setelah status transaksi diverifikasi di sisi server.

## Fitur utama

- Registrasi dan verifikasi perguruan tinggi.
- Pengelolaan akun mahasiswa dan kampus.
- Publikasi program PDLK dan pengaturan sasaran, kuota, serta deadline.
- Pendaftaran mahasiswa dengan unggahan CV dan dokumen pendukung.
- Pemeriksaan pendaftar serta perubahan status Diajukan, Diproses, Disetujui, dan Ditolak.
- Rekap dan ekspor data pendaftar.
- Paket Gratis dan Premium untuk perguruan tinggi.
- Integrasi pembayaran Midtrans Snap (Sandbox) dengan verifikasi webhook dan pemeriksaan ulang transaksi tertunda.
- Pusat notifikasi in-app untuk mahasiswa dan admin kampus, termasuk notifikasi pendaftaran, seleksi, program baru, dan pembayaran.

## Catatan validasi kuota

Kuota program tidak boleh diubah menjadi lebih kecil daripada jumlah mahasiswa yang sudah berstatus **Disetujui**. Pendaftar berstatus Diajukan, Diproses, dan Ditolak tidak dihitung sebagai peserta yang mengisi kuota.

## Integrasi Midtrans Snap (Sandbox)

Isi kredensial Sandbox pada `.env` lokal:

```dotenv
MIDTRANS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_CLIENT_KEY=SB-Mid-client-...
MIDTRANS_SIGNATURE_KEY=...
MIDTRANS_IS_PRODUCTION=false
```

`MIDTRANS_SIGNATURE_KEY` harus diisi dengan Signature Secret Key dari dashboard Midtrans. Jangan membagikan Server Key atau Signature Secret Key, dan jangan mengunggah `.env` ke repositori.

Atur Payment Notification URL pada dashboard Midtrans ke URL HTTPS publik yang berakhir dengan `/api/midtrans/notification`. Endpoint ini didaftarkan melalui routes/api.php sehingga tidak terkena proteksi CSRF form web. Untuk pengembangan lokal, gunakan tunnel HTTPS yang aktif dan perbarui URL di dashboard jika alamat tunnel berubah.

Paket yang dikonfigurasi:

- Premium Semester: Rp500.000 / 6 bulan.
- Premium Tahunan: Rp1.000.000 / 12 bulan.

CELS mengaktifkan Premium berdasarkan notifikasi pembayaran yang diverifikasi, bukan hanya berdasarkan halaman redirect. Uji skenario pembayaran berhasil, pending, expired, deny, dan cancel di Sandbox sebelum produksi.

## Notifikasi aplikasi

Notifikasi dashboard disimpan pada tabel `notifications` Laravel. Mahasiswa menerima informasi pendaftaran, perubahan seleksi, dan program baru yang sesuai sasaran. Admin kampus menerima notifikasi pendaftaran mahasiswa baru dan pembayaran langganan yang telah diverifikasi. Ikon lonceng pada navbar menampilkan jumlah notifikasi yang belum dibaca; halaman Notifikasi menyediakan riwayat dan aksi tandai sudah dibaca. Email untuk notifikasi status pendaftaran dan peninjauan registrasi kampus tetap mengikuti konfigurasi mail Laravel. Atur SMTP pada `.env` sebelum mengandalkan email di lingkungan produksi.

## Pengujian

Pengujian tambahan mencakup pusat notifikasi, pembatasan notifikasi antar-pengguna, dan pemeriksaan harga Premium Semester.

Jalankan seluruh pengujian setelah ekstensi PHP yang diperlukan terpasang:

```bash
php artisan test
```

Jika pengujian menggunakan SQLite in-memory, pastikan ekstensi `pdo_sqlite`, `dom`, `mbstring`, dan `xmlwriter` tersedia pada PHP CLI.

## Keamanan dan isi paket

ZIP distribusi tidak menyertakan `.env`, riwayat Git, `vendor`, `node_modules`, log, cache runtime, maupun dokumen privat yang diunggah pengguna. Setelah ekstraksi, jalankan kembali `composer install` dan `npm install`.
