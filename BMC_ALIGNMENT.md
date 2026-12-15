# Penyelarasan Sistem CELS dengan Business Model Canvas

Dokumen ini memetakan model bisnis CELS ke fitur yang tersedia pada source aplikasi. Bagian yang masih membutuhkan kegiatan operasional atau pengembangan lanjutan diberi keterangan agar tidak dipasarkan seolah-olah sudah tersedia.

## 1. Customer Segments
- **Pelanggan berbayar:** perguruan tinggi mitra yang berada di 10 provinsi Sumatera.
- **Pengguna pengelola:** admin kampus/unit pengelola PDLK.
- **Pengguna akhir:** mahasiswa, yang dapat mencari program dan mendaftar secara gratis.
- Mahasiswa dari kampus nonmitra tetap dapat menggunakan alur mahasiswa sesuai ketentuan verifikasi email dan persyaratan program.

## 2. Value Propositions
- Kampus dapat memublikasikan program PDLK, mengatur kuota/deadline/persyaratan, menerima pendaftaran, memeriksa dokumen, dan memperbarui status seleksi.
- Mahasiswa dapat menemukan program, mengirim pendaftaran beserta dokumen, dan memantau statusnya tanpa membayar.
- Paket Premium menyediakan kapasitas publikasi tanpa batas, direktori/verifikasi/impor mahasiswa, rekap, ekspor, dan dashboard statistik.

## 3. Channels
- Website CELS dan formulir pendaftaran kampus.
- Formulir permintaan demo/kontak pada website.
- Demonstrasi dan sosialisasi langsung ke perguruan tinggi merupakan kegiatan pemasaran tim, bukan fitur otomatis aplikasi.

## 4. Customer Relationships
- Pengajuan kampus diverifikasi oleh Admin CELS.
- Kampus yang disetujui memperoleh masa uji coba Premium 90 hari satu kali.
- Halaman Langganan menyediakan perbandingan paket, checkout, status, dan riwayat pembayaran. Pusat notifikasi in-app membantu mahasiswa dan admin kampus memantau perubahan penting.
- Dukungan teknis prioritas masih merupakan rencana layanan operasional; jangan dipasarkan sebagai layanan aktif sebelum tim menetapkan SLA dan kanal dukungannya.

## 5. Revenue Streams
- **Premium Semester:** Rp500.000 untuk 6 bulan.
- **Premium Tahunan:** Rp1.000.000 untuk 12 bulan.
- Paket Dasar/Gratis berharga Rp0 dan dibatasi maksimal 3 lowongan aktif.
- Pembayaran menggunakan Midtrans Snap. Status transaksi diverifikasi melalui Midtrans Status API dan notifikasi bertanda tangan sebelum hak Premium diberikan.
- Belum ada penagihan untuk mahasiswa maupun biaya kustomisasi/integrasi tambahan pada aplikasi saat ini.

## 6. Key Resources
- Aplikasi web Laravel, basis data, server/domain, aset dan dokumentasi CELS.
- Data kampus, program, pendaftaran, pembayaran, dan langganan.
- Tim pengembang serta admin operasional CELS.

## 7. Key Activities
- Pengembangan dan pemeliharaan aplikasi.
- Verifikasi kampus, pengelolaan program dan pendaftaran.
- Pengelolaan langganan dan verifikasi pembayaran.
- Dukungan pengguna, sosialisasi, dan evaluasi layanan.

## 8. Key Partnerships
- Perguruan tinggi mitra sebagai pelanggan dan penyedia program.
- Midtrans sebagai penyedia pemrosesan pembayaran.
- Penyedia hosting/server dan domain sebagai kebutuhan operasional.
- Kemitraan perusahaan/industri dapat dikembangkan untuk memperluas penyedia program; belum ada integrasi industri khusus yang diwajibkan aplikasi saat ini.

## 9. Cost Structure
- Infrastruktur server, hosting, domain, dan keamanan.
- Pengembangan, pemeliharaan, dan pencadangan data.
- Biaya transaksi payment gateway.
- Pemasaran, sosialisasi, dan dukungan operasional.
- Nilai biaya aktual belum dihitung otomatis oleh aplikasi dan perlu dicatat dalam pembukuan operasional.

## Aturan paket yang diterapkan
| Kapabilitas | Dasar/Gratis | Premium |
|---|---|---|
| Profil kampus dan dashboard dasar | Ya | Ya |
| Program aktif yang dipublikasikan | Maksimal 3 | Tanpa batas |
| Pendaftaran dan seleksi per program | Ya | Ya |
| Pemeriksaan dokumen pendaftar | Ya | Ya |
| Direktori dan verifikasi data mahasiswa | Tidak | Ya |
| Impor mahasiswa massal | Tidak | Ya |
| Rekap dan ekspor pendaftar | Tidak | Ya |
| Dashboard statistik kampus | Tidak | Ya |
| Logbook, penilaian, evaluasi, riwayat kegiatan | Belum tersedia | Segera Hadir |

## Aturan masa akses
- Kampus yang disetujui mendapat trial Premium selama 90 hari, satu kali per kampus.
- Pembelian saat trial dijadwalkan setelah trial berakhir agar sisa trial tidak hangus.
- Perpanjangan berbayar dimulai setelah langganan aktif/terjadwal sebelumnya berakhir.
- Setelah trial atau langganan berakhir, kampus aktif kembali menggunakan Dasar/Gratis; kampus tidak otomatis diblokir.
- Kampus yang dinonaktifkan Admin CELS tetap tidak dapat menggunakan modul kampus.
