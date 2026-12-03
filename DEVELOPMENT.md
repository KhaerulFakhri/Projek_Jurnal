# BSI SIPPN - Development Credentials

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Administrasi | administrasi@gmail.com | administrasi123 |
| Branch Manager | branchmanager@gmail.com | branchmanager123 |
| Nasabah | nasabah@bsi.local | password |
| Nasabah | siti@bsi.local | password |
| Nasabah | budi@bsi.local | password |

Catatan: Branch Manager (branch_manager) dan Nasabah (nasabah) hanya memiliki akses baca (read-only). Semua operasi tulis (POST/PUT/PATCH/DELETE) hanya untuk role Administrasi.

## Database

- Database: `bsi`
- Host: `127.0.0.1:3306`
- Username: `root`
- Password: `1234`

## Setup

```bash
composer install
php artisan migrate:fresh --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Akses aplikasi di: http://127.0.0.1:8000

## Testing

Test berjalan pada SQLite in-memory (`:memory:`) sesuai konfigurasi di `phpunit.xml`, sehingga tidak perlu database MySQL terpisah dan data development tidak tersentuh:

```bash
php artisan test
```

Test memakai `RefreshDatabase`, jadi skema dibuat ulang setiap kali test berjalan. Untuk menjalankan satu file/class saja:

```bash
php artisan test --filter=BsiGriyaTest
php artisan test tests/Feature/BsiGriyaTest.php
```

Untuk data demo alur BSI Griya (satu pengajuan per status + 3 permintaan kekurangan):

```bash
php artisan db:seed --class=BsiGriyaDemoSeeder
```

## Alur Aplikasi

1. **Nasabah** login/register, mengisi pengajuan 5 langkah (data pribadi, data pasangan, data pekerjaan, join income, detail pembiayaan), mengunggah dokumen, lalu submit.
2. **Administrasi** melihat pengajuan, mengubah status (diajukan → verifikasi_data → verifikasi_dokumen → diproses → disetujui/ditolak), dan memverifikasi dokumen.
3. **Branch Manager** hanya melihat (read-only) dashboard, nasabah, pengajuan, dokumen, dan laporan.

Alur khusus produk BSI Griya (formulir mandiri Nasabah) dijelaskan di [`docs/BSI-GRIYA.md`](docs/BSI-GRIYA.md).
