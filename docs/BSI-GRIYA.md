# BSI Griya — Formulir Mandiri & Kekurangan Berkas

Dokumen ini menjelaskan alur produk **BSI Griya** pada Portal Nasabah: formulir
mandiri yang diisi bertahap, permintaan kelengkapan berkas dari Admin, sampai
report status pengajuan.

---

## 1. Ringkasan

| Aspek | Keterangan |
| --- | --- |
| Produk | Hanya `BSI Griya` (`ProdukPembiayaan::Griya`) |
| Sisi | Nasabah (mengisi & mengunggah) & Admin (meminta & memverifikasi) |
| Penyimpanan formulir | tabel `formulir` |
| Penyimpanan berkas | tabel `berkas` (disk privat, bukan `public`) |
| Penyimpanan deficiency | tabel `kekurangan_berkas` |

Produk dikunci di sisi server. Field `tujuan_pembiayaan` dikirim sebagai
`<input type="hidden">`, tetapi `PengajuanGriyaRequest::dataPengajuan()`
**memaksa** nilainya menjadi `ProdukPembiayaan::Griya->value`, sehingga
input manual tidak dapat menguncikan produk lain.

---

## 2. Status pengajuan & report

Pengelompokan report diturunkan dari enum, bukan kolom terpisah, sehingga
mustahil tidak sinkron (`StatusPengajuan::kategori()`).

| Kategori report | Status |
| --- | --- |
| **On Progress** | `diajukan`, `verifikasi_data`, `verifikasi_dokumen`, `diproses` |
| **Selesai** | `disetujui`, `ditolak` |

Report tersedia di `GET /admin/report` dengan filter pencarian, status, kategori,
dan rentang tanggal. Filter yang sama dipakai oleh ekspor CSV
(`GET /admin/report/export`) sehingga layar dan file selalu konsisten.

Nomor formulir dibuat oleh `NomorPengajuanGenerator` dengan format
`BSI-GRIYA-<tahun>-<urutan>`, mis. `BSI-GRIYA-2026-0001`.

---

## 3. Formulir Nasabah

Wizard 3 langkah (Alpine.js):

1. Data Diri Pemohon
2. Alamat & Data Rekening
3. Pekerjaan & Pembiayaan

Route:

| Method | URI | Nama |
| --- | --- | --- |
| GET | `/nasabah/pengajuan/baru` | `nasabah.pengajuan.create` |
| POST | `/nasabah/pengajuan` | `nasabah.pengajuan.store` |
| GET | `/nasabah/pengajuan/{pengajuan}/ubah` | `nasabah.pengajuan.edit` |
| PUT | `/nasabah/pengajuan/{pengajuan}` | `nasabah.pengajuan.update` |

> `/pengajuan/baru` **wajib** didaftarkan sebelum `/pengajuan/{pengajuan}`.
> Jika urutannya dibalik, route `create` akan tertangkap `show` dan berakhir
> 404. Hal ini dijaga oleh test `test_admin_dan_nasabah_bisa_membuka_halaman_baru`.

### Auto-populate

- Halaman **create** mengisi awal dari akun Nasabah (nama, NIK, no HP, email).
- Halaman **edit** membaca nilai terbaru langsung dari record `formulir` milik
  Nasabah tersebut — bukan dari cache/cookie/session.

### Aturan penguncian

| Kondisi | Perilaku |
| --- | --- |
| Milik Nasabah lain | `403` |
| Status `disetujui` / `ditolak` | `403` (formulir terkunci) |
| Status On Progress | Boleh diubah |

Field yang boleh disimpan dibangun dari whitelist eksplisit
(`PengajuanGriyaRequest::FIELD`), sehingga input tak dikenal tidak bisa
melakukan mass-assignment.

### Validasi per langkah

`validateStep()` di sisi klien hanya memeriksa keberadaan field wajib per langkah.
**Validasi sesungguhnya tetap di server.** Bila server mengembalikan error,
formulir langsung membuka langkah yang bermasalah (`$stepAwal`) supaya Nasabah
tidak mengira pengajuannya sudah tersimpan.

---

## 4. Kekurangan berkas (Admin → Nasabah)

Arah ini **berlawanan** dengan `LaporanKoreksi` (yang berarah Nasabah → Admin).

| Status | Arti |
| --- | --- |
| `menunggu` | Menunggu Nasabah mengunggah |
| `menunggu_verifikasi` | Sudah diunggah, menunggu diperiksa Admin |
| `diterima` | Disetujui Admin |
| `ditolak` | Ditolak; Nasabah boleh mengunggah ulang |

Kategori menentukan format berkas yang diizinkan
(nilai taken dari `config/berkas.php`):

| Kategori | Jenis berkas | Format |
| --- | --- | --- |
| `data` | Koreksi isian formulir | — (tanpa unggah) |
| `dokumen` | Berkas arsip | `pdf`, `doc`, `docx`, `xls`, `xlsx` |
| `foto` | Hanya gambar | `jpg`, `jpeg`, `png`, `webp` (min. 100 px, maks. 6000 px) |

Batas ukuran berlaku untuk semua kategori: **4096 KB** (`berkas.max_kb`).

Route:

| Method | URI | Nama | Peran |
| --- | --- | --- | --- |
| GET | `/admin/kekurangan` | `admin.kekurangan.index` | Admin |
| GET | `/admin/kekurangan/buat` | `admin.kekurangan.create` | Admin |
| POST | `/admin/kekurangan` | `admin.kekurangan.store` | Admin |
| GET | `/admin/kekurangan/{kekurangan}` | `admin.kekurangan.show` | Admin |
| PATCH | `/admin/kekurangan/{kekurangan}/verifikasi` | `admin.kekurangan.verifikasi` | Admin |
| DELETE | `/admin/kekurangan/{kekurangan}` | `admin.kekurangan.destroy` | Admin |
| GET | `/nasabah/kekurangan` | `nasabah.kekurangan.index` | Nasabah |
| POST | `/nasabah/kekurangan/{kekurangan}/unggah` | `nasabah.kekurangan.upload` | Nasabah |

### Keamanan

- `user_id` deficiency **tidak pernah** diambil dari input. Nilainya diturunkan
  dari pemilik pengajuan pada `StoreKekuranganBerkasRequest::dataKekurangan()`.
  Bila pengajuan tidak terhubung ke akun Nasabah, request gagal validasi.
- Hanya Admin yang boleh membuat/verifikasi; hanya pemilik yang boleh mengunggah.
- Status hanya dapat diputus dari `menunggu_verifikasi`
  (`StatusKekurangan::transisiVerifikasi()`).
- Unduhan berkas memakai `GET /berkas/{berkas}`; route berada di dalam group
  `auth`, dan `BerkasController` memeriksa kepemilikan.

---

## 5. Role

| Role | Akses |
| --- | --- |
| `administrasi` | Seluruh fitur Admin |
| `nasabah` | Formulir sendiri + kekurangannya sendiri |
| `branch_manager` | Read-only, tidak mendapat report Admin |

Route yang dilindungi `role:` middleware menolak dengan **403**
(lihat `app/Http/Middleware/EnsureRole.php`).

---

## 6. Data demo

```bash
php artisan db:seed --class=BsiGriyaDemoSeeder
```

Seeder ini membuat satu pengajuan untuk **setiap** status pada enum (sehingga
report On Progress/Selesai langsung terisi) plus 3 permintaan kekurangan pada
status berbeda. Sifatnya idempotent dan **tidak** dipanggil dari
`DatabaseSeeder`, agar test suite bebas dari data contoh.

Akun demo (dari `DatabaseSeeder`):

| Email | Role | Password |
| --- | --- | --- |
| `admin@bsi.local` | Administrasi | `password` |
| `nasabah@bsi.local` | Nasabah | `password` |
| `siti@bsi.local` | Nasabah | `password` |
| `budi@bsi.local` | Nasabah | `password` |
| `bm@bsi.local` | Branch Manager | `password` |

---

## 7. Testing

```bash
php artisan test --filter=BsiGriyaTest
```

`tests/Feature/BsiGriyaTest.php` (30 test) menutup:

- produk terkunci ke BSI Griya
- auto-populate form edit
- kepemilikan & penguncian formulir
- Admin membuat deficiency + `user_id` tidak dapat dimanipulasi
- unggah, validasi tipe/ukuran, dan unggah ulang setelah ditolak
- verifikasi terima/tolak serta transisi status
- report On Progress/Selesai + ekspor CSV
- otorisasi role & privately-held berkas
- seeder data demo (kelengkapan status + idempotensi)

---

## 8. Catatan

- Unggah BAST **umum** belum diimplementasikan; tabel `bast` masih metadata-only.
  Fitur ini fokus pada deficiency.
- `griya.*` pada `lang/id.json` adalah file JSON **datar** (flat), bukan
  bersarang. Kunci ditulis penuh, mis. `"griya.title"`.
