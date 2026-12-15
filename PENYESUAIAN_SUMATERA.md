# CELS – Penyesuaian Fokus Wilayah Sumatera

## Keputusan cakupan
Pada tahap awal, CELS hanya menerima perguruan tinggi mitra yang lokasi fisik kampusnya berada di salah satu dari 10 provinsi di Sumatera: Aceh, Sumatera Utara, Sumatera Barat, Riau, Kepulauan Riau, Jambi, Sumatera Selatan, Kepulauan Bangka Belitung, Bengkulu, dan Lampung.

## Perubahan implementasi
- Daftar kampus pada formulir pendaftaran mitra difilter ke 10 provinsi Sumatera.
- Kampus baru yang tidak ada di daftar wajib mengisi kota/kabupaten dan memilih provinsi Sumatera.
- Backend memvalidasi ulang provinsi dan tipe kampus; manipulasi request tidak dapat mendaftarkan kampus luar Sumatera.
- Admin CELS tidak dapat menyetujui pengajuan kampus di luar cakupan Sumatera.
- Console kampus, daftar mitra, daftar program admin, dashboard admin, dan penemuan program mahasiswa menggunakan cakupan mitra regional.
- Mahasiswa dari perguruan tinggi mana pun dapat mendaftar secara gratis; pilihan dan pendaftaran program mengikuti sasaran peserta serta persyaratan tiap program. Mahasiswa dari kampus nonmitra mengisi nama perguruan tinggi dan memverifikasi email institusi.
- Halaman utama menyebut cakupan Sumatera dan menampilkan Paket Gratis serta harga Premium Rp500.000/semester atau Rp1.000.000/tahun.

## Aturan bisnis yang dipertahankan
- Paket Gratis: maksimal 3 lowongan aktif.
- Paket Premium: lowongan aktif tanpa batas, rekap pendaftar, ekspor Excel.
- Masa uji coba Premium: 90 hari dan hanya satu kali per kampus. Pembelian selama trial dijadwalkan mulai setelah trial berakhir; perpanjangan dimulai setelah langganan sebelumnya berakhir. Setelah trial/langganan habis, kampus tetap dapat memakai Paket Gratis.
- Dashboard statistik kampus sudah tersedia pada Paket Premium. Logbook, penilaian/evaluasi, riwayat kegiatan, dan bantuan teknis prioritas tetap berstatus Segera Hadir sampai diimplementasikan dan diuji.

## Pembayaran Midtrans
- Gunakan kredensial Sandbox pada `.env` selama pengembangan (`MIDTRANS_IS_PRODUCTION=false`).
- Isi `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, dan `MIDTRANS_SIGNATURE_KEY` dari environment Sandbox. Jangan commit `.env` atau membagikan kredensial.
- Atur Payment Notification URL ke endpoint HTTPS publik `/payments/midtrans/notification`. URL ngrok sementara hanya berlaku selama tunnel aktif.
- Status pembayaran diverifikasi kembali melalui Get Status API; redirect browser bukan bukti pembayaran.

## Menjalankan proyek
1. Backup database terlebih dahulu.
2. Ekstrak source code dan siapkan `.env` sendiri berdasarkan `.env.example`. File `.env` lokal tidak disertakan dalam arsip ini.
3. Jalankan `composer install` dan `npm install` bila dependensi belum tersedia.
4. Jalankan `php artisan migrate`. Migrasi subscription plan yang sudah ada tetap disertakan.
5. Jalankan `php artisan optimize:clear`.
6. Jalankan `php artisan serve`.

## Pemeriksaan
Seluruh file PHP di `app`, `routes`, `config`, `database/migrations`, dan `tests` diperiksa dengan `php -l`. Feature test hak akses trial/langganan ditambahkan pada `tests/Feature/CampusEntitlementTest.php`. Pengujian PHPUnit dan integrasi browser/database tetap harus dijalankan di komputer pengembang karena arsip source tidak menyertakan konfigurasi `.env`, database lokal, maupun folder `vendor`.
