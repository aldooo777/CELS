# Catatan Penyempurnaan CELS

Paket ini menggunakan source CELS yang sudah memuat fitur Gratis/Premium dan integrasi pembayaran Midtrans. Perbaikan pada tahap ini difokuskan pada temuan non-email; konfigurasi serta pengiriman email sengaja ditunda ke tahap terakhir.

## Perubahan pada source

1. **Pencarian lintas database**
   - Pencarian program dan mahasiswa memakai `LOWER(...) LIKE ?` dengan parameter binding, bukan operator PostgreSQL-only `ILIKE`.
   - Ini membuat query pencarian lebih mudah dipindahkan antara PostgreSQL, MySQL, dan SQLite.

2. **Keamanan pratinjau impor mahasiswa**
   - Kata sandi yang dimasukkan melalui file Excel/CSV dienkripsi sebelum disimpan sementara di session.
   - Kata sandi hanya didekripsi ketika admin mengonfirmasi proses impor.
   - Kunci session impor diperbarui agar pratinjau lama yang mungkin masih menyimpan kata sandi mentah tidak dipakai lagi.

3. **Validasi NIM saat registrasi mandiri**
   - Format NIM dibatasi ke huruf, angka, titik, dan tanda hubung.
   - NIM diperiksa agar tidak terdaftar ganda pada kampus yang sama.

4. **Penanganan berkas profil**
   - Foto baru disimpan dan path database diperbarui sebelum foto lama dihapus. Kegagalan penyimpanan foto baru tidak langsung menghapus foto lama.

5. **Penanganan berkas pendaftaran kampus dan pendaftaran program**
   - Berkas disimpan sebelum proses database.
   - Jika penyimpanan data gagal, berkas yang baru diunggah dibersihkan agar tidak tertinggal sebagai file yatim.

6. **Validasi perubahan kuota program**
   - Kuota tidak dapat diturunkan di bawah jumlah mahasiswa yang sudah berstatus Disetujui.
   - Pendaftar berstatus Diajukan, Diproses, atau Ditolak tidak dihitung sebagai peserta yang mengisi kuota.

7. **Dokumentasi proyek**
   - README Laravel bawaan diganti dengan panduan instalasi dan konfigurasi CELS berbahasa Indonesia.
   - Ditambahkan catatan konfigurasi yang harus diperiksa sebelum publikasi.

## Alur yang sudah diperiksa melalui pengujian manual pengguna

- Mahasiswa membuka detail program, mengunggah CV, dan mengirim pendaftaran.
- Status pendaftaran tampil sebagai Diajukan pada sisi mahasiswa dan kampus.
- Admin kampus membuka detail pendaftar sehingga status berubah menjadi Diproses.
- Admin kampus dapat mengubah status menjadi Disetujui atau Ditolak.
- Catatan penolakan tampil pada halaman status pendaftaran mahasiswa.
- Perubahan program dapat disimpan dan ditampilkan kembali pada halaman detail.
- Setelah status ditolak, jumlah peserta yang disetujui kembali berkurang sesuai status aktual.

Alur-alur tersebut sudah ditunjukkan berhasil pada screenshot pengujian. Tidak dilakukan perubahan kode pada alur yang sudah sesuai; perubahan tambahan difokuskan pada validasi kuota agar jumlah peserta Disetujui tidak dapat melampaui kuota setelah program diedit.

## Pemeriksaan yang dilakukan

- Seluruh file PHP pada `app`, `routes`, `database`, `config`, `bootstrap`, dan `tests` diperiksa dengan `php -l`.
- `php artisan route:list` berhasil dijalankan pada source sebelum pembersihan dependensi.
- Pengujian PHPUnit dan kompilasi Blade belum dapat dijalankan di lingkungan pemeriksaan ini karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia. Driver PDO database juga perlu tersedia pada mesin pengembangan.

## Pemeriksaan manual yang tetap diperlukan

- Uji perubahan kuota: kuota di bawah jumlah peserta Disetujui harus ditolak; kuota sama dengan atau lebih besar dari jumlah peserta Disetujui harus diterima.
- Jalankan `composer install`, `npm install`, dan `npm run build` pada komputer pengembangan.
- Sesuaikan `.env` dengan database. Konfigurasi SMTP dan uji email notifikasi dikerjakan pada tahap terakhir, sesuai keputusan pengguna.
- Jalankan `php artisan migrate --seed` pada database pengembangan yang sudah dicadangkan.
- Uji alur registrasi kampus, persetujuan admin, registrasi/verifikasi mahasiswa, impor Excel, pembuatan program, pendaftaran program, perubahan status, rekap, dan ekspor.
- Ganti informasi kontak, alamat, tautan sosial, serta statistik contoh pada `config/cels.php` dengan data resmi yang sudah diverifikasi.

## Isi paket

Paket berisi source code, migration, seeder, Blade, aset publik, file konfigurasi contoh, dan lockfile dependency. File `.env` pribadi, riwayat Git, `vendor`, `node_modules`, log, cache runtime, dan dokumen unggahan privat tidak disertakan.

## Pemisahan Hak Akses Paket Gratis dan Premium

- Paket Gratis dibatasi maksimal 3 lowongan aktif. Batas dihitung dari lowongan yang sudah terbit, masih dibuka, dan belum melewati deadline.
- Paket Premium tidak dibatasi jumlah lowongan aktif.
- Rekap dan ekspor pendaftar hanya dapat diakses kampus dengan hak Premium.
- Direktori mahasiswa, verifikasi mahasiswa, impor massal, dan unduhan template impor hanya dapat diakses kampus dengan hak Premium.
- Seluruh endpoint Premium dilindungi middleware `campus.premium` di dalam grup `campus.active`, termasuk endpoint GET, POST, dan DELETE. Akses URL langsung dari Paket Gratis diarahkan ke halaman Langganan.
- Dashboard statistik hanya dihitung dan ditampilkan untuk kampus dengan hak Premium. Dashboard Paket Gratis menampilkan informasi paket serta alur dasar pengelolaan program dan pendaftaran.
- Menu Mahasiswa dan Rekap & Ekspor hanya ditampilkan pada navigasi kampus yang memiliki akses Premium.
- Perbandingan paket pada halaman publik dan halaman Langganan diselaraskan dengan fitur yang benar-benar tersedia. Harga semester pada halaman publik, halaman langganan, dan konfigurasi Midtrans diselaraskan menjadi Rp500.000; harga tahunan Rp1.000.000. Masa uji coba tetap 90 hari sesuai model bisnis CELS.
- Halaman Langganan menampilkan perbandingan fitur Gratis dan Premium. Logbook, penilaian/evaluasi, dan riwayat kegiatan tetap diberi label Segera Hadir karena belum diimplementasikan sebagai fitur operasional.
- Hak Premium mencakup masa uji coba yang masih berlaku atau langganan berbayar aktif; setelah berakhir, kampus kembali menggunakan Paket Gratis.

### Pengujian tambahan

`CampusEntitlementTest` mencakup batas publikasi tiga lowongan aktif untuk Gratis dan publikasi lebih dari tiga lowongan untuk Premium. `CampusPremiumAccessTest` menambahkan pemeriksaan akses langsung ke modul Premium, serta memastikan Dashboard dan pengelolaan program dasar tetap dapat digunakan oleh Paket Gratis.

Pemeriksaan sintaks PHP pada folder `app`, `tests`, `routes`, dan `database` berhasil. PHPUnit dan kompilasi Blade belum dapat dijalankan pada lingkungan penyusunan ZIP ini karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia; jalankan kembali `php artisan test` pada lingkungan lokal yang lengkap.

## Penyelarasan BMC dan harga langganan

- Model bisnis menggunakan SaaS freemium: perguruan tinggi mitra di 10 provinsi Sumatera adalah pelanggan institusi, sedangkan mahasiswa dapat menggunakan fitur pencarian dan pendaftaran secara gratis.
- Paket Dasar/Gratis memiliki batas maksimal 3 lowongan aktif; Premium tidak dibatasi dan memperoleh direktori/verifikasi/impor mahasiswa, rekap/ekspor, serta statistik.
- Harga Premium Semester diselaraskan menjadi Rp500.000 untuk 6 bulan dan Premium Tahunan Rp1.000.000 untuk 12 bulan. Konfigurasi harga Midtrans menjadi sumber nominal transaksi; halaman publik menggunakan nilai konfigurasi yang sama.
- Masa uji coba Premium adalah 90 hari dan satu kali per kampus. Alur ini sudah diatur melalui `Campus::TRIAL_DAYS` dan penanda `trial_used_at`.
- Pemetaan sembilan blok BMC dan batas fitur yang tersedia didokumentasikan pada `BMC_ALIGNMENT.md`.
- Ditambahkan pengujian konfigurasi harga dan masa uji coba pada `CampusEntitlementTest`.


## Pembaruan notifikasi dan rekonsiliasi pembayaran

- Menambahkan tabel database notifications dan pusat notifikasi untuk pengguna yang sudah login.
- Ikon lonceng pada navbar menampilkan jumlah notifikasi belum dibaca; dashboard mahasiswa dan admin kampus menampilkan lima notifikasi terbaru.
- Mahasiswa menerima notifikasi saat pendaftaran dikirim, saat status seleksi berubah, dan saat program baru yang sesuai sasaran dipublikasikan.
- Admin kampus menerima notifikasi saat ada pendaftaran mahasiswa baru dan saat pembayaran Premium berhasil diverifikasi.
- Notifikasi peninjauan registrasi kampus juga disimpan di database, selain kanal email yang sudah ada.
- Menambahkan aksi Periksa status pada transaksi Pending. Aksi ini meminta status langsung dari Midtrans Status API dan memperbarui langganan hanya jika status pembayaran terverifikasi.
- Harga Premium Semester diperbarui menjadi Rp500.000 untuk 6 bulan; Premium Tahunan tetap Rp1.000.000 untuk 12 bulan.
- Menambahkan pengujian pusat notifikasi: notifikasi pengguna sendiri dapat dilihat dan dibaca, sedangkan notifikasi pengguna lain tidak dapat diakses.

Catatan verifikasi: `php artisan route:list` berhasil dan seluruh file PHP yang diubah lolos `php -l`. PHPUnit belum dapat dijalankan di lingkungan penyusunan karena ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` tidak tersedia. Jalankan `php artisan migrate` dan `php artisan test` pada lingkungan lokal dengan ekstensi PHP lengkap.
