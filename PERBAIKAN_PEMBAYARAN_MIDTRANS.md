# Perbaikan integrasi pembayaran Midtrans CELS

## Perubahan
- Checkout Snap tetap menggunakan `MIDTRANS_SERVER_KEY`.
- Pemeriksaan status transaksi (`GET /v2/{order_id}/status`) sekarang menggunakan `MIDTRANS_STATUS_SERVER_KEY`.
- Jika `MIDTRANS_STATUS_SERVER_KEY` tidak diisi, sistem tetap memakai `MIDTRANS_SERVER_KEY` untuk kompatibilitas instalasi lama.
- Harga paket tetap: Premium Semester Rp500.000 (6 bulan) dan Premium Tahunan Rp1.000.000 (12 bulan).
- Tidak ada perubahan skema database atau migrasi.

## Konfigurasi `.env`
Pastikan kredensial berasal dari environment Sandbox yang sama:
```dotenv
MIDTRANS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_STATUS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_CLIENT_KEY=SB-Mid-client-...
MIDTRANS_SIGNATURE_KEY=...
MIDTRANS_IS_PRODUCTION=false
```

`MIDTRANS_STATUS_SERVER_KEY` harus merupakan Server Key Sandbox aktif yang memiliki izin **Read** untuk pemeriksaan status transaksi. `MIDTRANS_SERVER_KEY` untuk checkout harus memiliki izin membuat transaksi Snap. Kedua key boleh berbeda.

## Setelah menimpa file
Jalankan dari folder proyek:
```bash
php artisan optimize:clear
php artisan test
```

Tidak perlu menjalankan `composer install` karena tidak ada dependensi baru, dan tidak perlu `php artisan migrate` karena tidak ada migrasi baru.

Jika pemeriksaan status masih mendapat HTTP 403, periksa izin **Read** pada detail Server Key di Midtrans Sandbox serta pastikan key tersebut milik environment Sandbox, bukan Production.
