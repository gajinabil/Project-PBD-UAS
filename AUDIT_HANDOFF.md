# Audit Handoff Project PBD

**Tanggal snapshot:** 24 November 2026  
**Tujuan:** konteks proyek untuk dilanjutkan oleh AI/developer lain.  
**Ruang lingkup:** pembacaan kode, route, migrasi, tes, dan inspeksi read-only database aktif. Tidak ada kode atau data bisnis yang diubah.

## Ringkasan cepat

Project ini adalah aplikasi Laravel 13 / PHP 8.3 untuk pengadaan barang dan pencatatan persediaan, memakai Blade dan query SQL langsung melalui Laravel DB facade. Database aktif yang berhasil diperiksa adalah MySQL `uts`; koneksi SQLite yang tersedia di project tidak memiliki tabel. Jangan menganggap file `.env.example` sebagai cerminan konfigurasi runtime.

**Sudah memiliki alur kerja utama:** login/session sederhana, CRUD master barang/vendor/satuan/user, CRUD pengadaan, dan pembuatan penerimaan barang melalui stored procedure.

**Belum selesai/read-only:** role hanya daftar; retur, penjualan, dan margin belum mempunyai alur tulis dari aplikasi; kartu stok hanya daftar; tombol tambah pada halaman retur/penjualan/margin dinonaktifkan. Dashboard juga masih menampilkan angka statis.

**Prioritas tertinggi:**
1. Tiga trigger penjualan memanggil `sp_hitung_ulang_penjualan`, tetapi procedure tersebut tidak ada pada daftar routine database aktif.
2. Terdapat tiga margin berstatus aktif sekaligus (`10`, `15`, `20`), bertentangan dengan perilaku `sp_ubah_margin_aktif` yang seharusnya menonaktifkan semuanya lalu membuat satu margin aktif.
3. Schema bisnis, view, stored procedure, function, dan trigger tidak dikelola oleh file migration/SQL di repo. Fresh setup berdasarkan migration yang ada belum dapat membangun database bisnis ini.
4. Tes feature yang ada gagal karena mengharapkan `/` berstatus 200, padahal route `/` saat ini mengarahkan ke `/login` (302).

## Kondisi project dan cakupan fitur

| Area | Kondisi yang terbukti dari kode/route |
|---|---|
| Autentikasi | Login membaca tabel `user` dan `role`, membuat session `iduser`, `username`, `idrole`, `nama_role`; logout membatalkan session. Password plaintext lama diterima lalu di-hash setelah login berhasil. |
| Dashboard | Query data ada di controller, tetapi Blade menampilkan angka hardcoded (`3`, `3`, `0`, `0`), bukan variabel hasil query. |
| Barang | CRUD; validasi satuan/duplikasi; penghapusan ditolak bila sudah dipakai. |
| Vendor | CRUD; mencegah duplikasi nama dan penghapusan jika sudah dipakai pengadaan. |
| Satuan | CRUD; mencegah duplikasi nama dan penghapusan jika sudah dipakai barang. |
| User | CRUD dengan hash password, validasi role/username, dan proteksi penghapusan jika sudah direferensikan transaksi. |
| Role | Hanya halaman daftar dari `role_vu`; tidak ada route tambah/ubah/hapus. |
| Pengadaan | CRUD; membuat/menghapus/mengubah detail memakai procedure; transaksi DB membungkus pembuatan dan update. Tidak boleh diubah/dihapus jika sudah punya penerimaan. |
| Penerimaan | Daftar, form untuk pengadaan belum lengkap, dan penyimpanan lewat `sp_tambah_penerimaan` serta `sp_tambah_detail_penerimaan` di dalam transaksi. |
| Retur | Hanya daftar retur. Tombol tambah disabled; tidak ada route/controller untuk membuat retur. |
| Penjualan | Hanya daftar penjualan. Tombol tambah disabled; tidak ada route/controller untuk membuat transaksi/detail penjualan. |
| Margin | Hanya daftar dari `margin_vu`. Tombol tambah disabled; tidak ada endpoint aplikasi untuk memakai `sp_ubah_margin_aktif`. |
| Kartu stok | Hanya daftar dari `stok_vu`; tidak ada UI untuk mengubah stok langsung. |

Ada 40 route aplikasi. Pemeriksaan autentikasi dilakukan dengan pengecekan `session()->has('iduser')` di banyak controller. `RoleMiddleware` saat ini hanya meneruskan request dan tidak mengotorisasi role; belum tampak pembatasan akses berbasis role. Route penulisan tidak dibungkus middleware khusus.

## Database aktif

**Temuan koneksi:** Laravel Boost melaporkan default connection `mysql`, database `uts`. `database/database.sqlite` terdeteksi kosong melalui koneksi SQLite. `.env.example` menetapkan `DB_CONNECTION=sqlite`, jadi konfigurasi contoh dan database runtime berbeda.

### Objek yang ditemukan

- **24 base tables**, termasuk tabel bisnis dan tabel framework Laravel.
- **11 views:** `barang_view`, `barang_vu`, `margin_vu`, `penerimaan_vu`, `pengadaan_vu`, `pengadaankrg_vu`, `role_vu`, `satuan_vu`, `stok_vu`, `user_vu`, `vendor_vu`.
- **16 stored procedures**
- **5 functions**
- **14 triggers**
- Foreign key bisnis terpasang pada relasi antar tabel utama.
- Semua objek routine/view yang terlihat melaporkan `DEFINER=root@localhost`; perlu diperiksa ulang saat deployment dengan akun database non-root.

### Tabel bisnis dan jumlah record saat audit

| Tabel | Kolom inti | Record |
|---|---|---:|
| `role` | `idrole`, `nama_role` | 3 |
| `user` | `iduser`, `username`, `password`, `idrole` | 2 |
| `satuan` | `idsatuan`, `nama_satuan`, `status` | 5 |
| `barang` | `idbarang`, `jenis`, `nama`, `idsatuan`, `status`, `harga` | 8 |
| `vendor` | `idvendor`, `nama_vendor`, `badan_hukum`, `status` | 3 |
| `pengadaan` | waktu, user, status, vendor, subtotal, PPN, total | 4 |
| `detail_pengadaan` | harga, jumlah, subtotal, barang, pengadaan | 5 |
| `penerimaan` | waktu, status, pengadaan, user | 6 |
| `detail_penerimaan` | penerimaan, barang, jumlah diterima, harga, subtotal | 8 |
| `kartu_stok` | jenis transaksi, masuk, keluar, stock, barang, satuan | 8 |
| `margin_penjualan` | waktu, persen, status, user | 3 |
| `retur`, `detail_retur` | header/detail retur | 0, 0 |
| `penjualan`, `detail_penjualan` | header/detail penjualan | 0, 0 |

Selain tabel bisnis, database mempunyai tabel bawaan Laravel seperti `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, `job_batches`, `failed_jobs`, dan `migrations`. Aplikasi bisnis memakai `user` (singular), bukan model default `users`.

### Status migrasi

Isi tabel `migrations` hanya tiga migration bawaan Laravel:

- `0001_01_01_000000_create_users_table`
- `0001_01_01_000001_create_cache_table`
- `0001_01_01_000002_create_jobs_table`

Tidak ditemukan file `.sql` di root maupun folder `database/`. Schema bisnis dan objek DB yang dipakai aplikasi karena itu tidak direproduksi oleh migration/SQL project yang ditemukan. Simpan definisi database dalam migration atau SQL versioned sebelum mengandalkan fresh install atau perpindahan database.

## Function database

1. `Fn_Barang_Dari_Penerimaan(p_iddetail_penerimaan)` — mengambil ID barang dari detail penerimaan.
2. `Fn_Hitung_Ppn(p_subtotal)` — menghitung PPN dengan `ROUND(subtotal * 0.11)`.
3. `Fn_Hitung_Subtotal(p_harga, p_jumlah)` — hasil perkalian harga dengan jumlah.
4. `Fn_Id_Satuan_Barang(p_idbarang)` — mengambil satuan barang.
5. `Fn_Stok_Terakhir(p_idbarang)` — mengambil `stock` dari kartu stok dengan ID kartu stok terbesar; default 0 jika belum ada.

## Stored procedure database

- **Pengadaan:** `tambah_pengadaan`, `tambah_detail_pengadaan`, `tampil_detail_pengadaan`, `hapus_detail_pengadaan`, `hapus_pengadaan`, `sp_hitung_ulang_pengadaan`.
- **Penerimaan:** `sp_tambah_penerimaan`, `sp_tambah_detail_penerimaan`, `sp_perbarui_status_pengadaan_dari_penerimaan`.
- **Persediaan/validasi:** `sp_catat_kartu_stok`, `sp_catat_selisih_penjualan`, `sp_catat_stok_retur`, `sp_validasi_jumlah`, `sp_validasi_retur`, `sp_validasi_stok`.
- **Margin:** `sp_ubah_margin_aktif`.

Ringkas perilaku penting:

- Detail pengadaan memvalidasi jumlah positif, menghitung subtotal, dan menghitung ulang subtotal/PPN/total header.
- Procedure penerimaan mengunci row pengadaan saat membuat penerimaan. Detail penerimaan memeriksa barang termasuk dalam pengadaan dan jumlahnya tidak melampaui sisa yang dipesan.
- Penerimaan mencatat barang masuk pada kartu stok dan memperbarui status pengadaan berdasarkan jumlah yang telah diterima.
- Validasi penjualan memeriksa stok; perubahan jumlah penjualan membuat mutasi selisih; hapus detail penjualan mengembalikan jumlah ke stok.
- Retur memakai `sp_validasi_retur`; trigger retur mencatat mutasi keluar (`K`), sesuai interpretasi pengembalian barang ke vendor.
- `sp_ubah_margin_aktif` mengubah semua status aktif menjadi tidak aktif lalu menambah satu record aktif.

## Trigger database

| Tabel | Trigger | Efek |
|---|---|---|
| `detail_pengadaan` | `trg_detail_pengadaan_before_insert`, `trg_detail_pengadaan_before_update` | Validasi jumlah dan set subtotal. |
| `detail_pengadaan` | `trg_detail_pengadaan_after_insert`, `trg_detail_pengadaan_after_update`, `trg_detail_pengadaan_after_delete` | Hitung ulang nilai header pengadaan. |
| `detail_penerimaan` | `trg_detail_penerimaan_before_insert` | Validasi jumlah dan set subtotal penerimaan. |
| `detail_penerimaan` | `trg_detail_penerimaan_after_insert` | Catat stok masuk dan perbarui status pengadaan. |
| `detail_penjualan` | `trg_detail_penjualan_before_insert`, `trg_detail_penjualan_before_update` | Validasi jumlah/stok dan set subtotal. |
| `detail_penjualan` | `trg_detail_penjualan_after_insert`, `trg_detail_penjualan_after_update`, `trg_detail_penjualan_after_delete` | Catat mutasi stok dan hitung ulang total penjualan. |
| `detail_retur` | `trg_detail_retur_before_insert` | Validasi jumlah dan kecukupan stok. |
| `detail_retur` | `trg_detail_retur_after_insert` | Catat mutasi stok retur. |

## Temuan / tindak lanjut prioritas

### P0 — Procedure yang dipanggil trigger penjualan tidak ditemukan

`trg_detail_penjualan_after_insert`, `trg_detail_penjualan_after_update`, dan `trg_detail_penjualan_after_delete` memanggil `sp_hitung_ulang_penjualan`. Query ke `information_schema.ROUTINES` tidak menemukan procedure tersebut. Saat ini tabel penjualan/detail penjualan kosong dan aplikasi belum punya route tulis penjualan, jadi jalur itu belum teruji dari UI. Sebelum implementasi penjualan, buat/restore procedure yang hilang dan uji seluruh trigger pada database test.

### P1 — Lebih dari satu margin aktif

Database saat audit berisi tiga record aktif: ID 1 = 10%, ID 2 = 15%, ID 3 = 20%. Tidak ada constraint unik yang mencegah lebih dari satu status aktif. Tentukan margin aktif yang benar, rapikan data dengan persetujuan pemilik data, lalu buat mekanisme yang menjaga invariant satu margin aktif (termasuk konkurensi).

### P1 — Schema database tidak dapat direkonstruksi dari repo

Hanya migration tabel framework yang tercatat. View, function, procedure, trigger, dan tabel bisnis ada di database aktif tetapi tidak ditemukan sebagai migration atau file SQL. Fresh database berdasarkan repo tidak akan mempunyai schema yang diperlukan aplikasi. Version-kan definisi DB dan dokumentasikan urutan instalasinya.

### P1 — Validasi stok dan mutasi tidak lengkap untuk semua perubahan

- `detail_penerimaan` hanya mempunyai trigger INSERT; UPDATE/DELETE detail tidak memutakhirkan kartu stok atau status pengadaan.
- Trigger UPDATE penjualan memanggil pencatatan selisih memakai `NEW.idbarang` dan jumlah lama/baru. Jika `idbarang` pada detail berubah, stok barang lama tidak dipulihkan dengan benar.
- Validasi stok membaca stok terakhir tanpa locking yang terlihat; uji kasus dua penjualan bersamaan sebelum transaksi penjualan dipakai.
- Aplikasi saat ini tidak menyediakan edit detail penerimaan/penjualan, tetapi jalur SQL langsung tetap bisa menimbulkan ketidakkonsistenan.

### P2 — Role belum menjadi otorisasi

Role tersimpan dan ditampilkan, tetapi middleware tidak melakukan pemeriksaan role dan route tidak dikelompokkan berdasarkan role. Semua controller yang memakai pemeriksaan session hanya memastikan user login, bukan memastikan hak aksesnya.

### P2 — Dashboard statistik tidak mencerminkan database

Controller memuat total dari database, namun view menampilkan nilai hardcoded. Data pada saat audit: 8 barang, 3 vendor, 4 pengadaan, 0 penjualan; angka UI tidak terikat pada data ini.

### P2 — Modul transaksi masih berupa daftar

Retur dan penjualan masing-masing mempunyai tabel dan trigger DB, tetapi route/controller hanya menampilkan data. Margin mempunyai procedure untuk mengubah margin aktif, tetapi aplikasi hanya menampilkan daftar. Kartu stok juga hanya menampilkan view.

### P2 — Tes awal gagal

`php artisan test --compact`: 2 test dijalankan, 1 lulus, 1 gagal. `Tests\Feature\ExampleTest::test_the_application_returns_a_successful_response` meminta `GET /` berstatus 200, sedangkan route `/` memang me-redirect ke `/login` (302). Tes yang ada masih test skeleton; belum ditemukan tes untuk alur bisnis atau procedure/trigger.

## Pemeriksaan data yang dilakukan

- Jumlah record: tabel bisnis dihitung; tidak ada row retur maupun penjualan.
- Subtotal, PPN, total pengadaan cocok dengan agregat detail untuk semua pengadaan yang diperiksa (0 mismatch).
- Status pengadaan cocok dengan perhitungan penerimaan terhadap jumlah pesanan (0 mismatch).
- Stok terakhir kartu stok cocok dengan `SUM(masuk) - SUM(keluar)` per barang pada data saat audit (0 mismatch).
- Pemeriksaan invariants margin menemukan 3 record aktif (bukan 1).

## Stack dan file entry point

- Laravel `^13.17`, PHP `^8.3`; PHPUnit `^12.5`; frontend Vite + Tailwind CSS.
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/`
- Blade: `resources/views/`
- Config DB: `config/database.php`
- Migration yang tersedia: `database/migrations/`
- Tes: `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php`
- Tidak ada model bisnis selain model default `User` yang ditemukan pada folder `app/Models`.

## Batasan audit

Workspace ini tidak terdeteksi sebagai Git repository, jadi audit tidak bisa membandingkan commit, branch, atau perubahan historis. “Sudah dikerjakan/belum” di atas berarti status yang dapat dibuktikan dari file dan database pada snapshot ini, bukan rekonstruksi kronologi pekerjaan. Database dibaca melalui koneksi aktif; definisi file `.env` aktual tidak disertakan agar rahasia konfigurasi tidak masuk ke handoff. Jumlah dan data database dapat berubah setelah tanggal audit.

## Prompt awal untuk AI berikutnya

> Baca `AUDIT_HANDOFF.md` terlebih dahulu dan gunakan sebagai snapshot, bukan asumsi bahwa database selalu sama. Project Laravel 13/PHP 8.3 menggunakan MySQL untuk database bisnis, tetapi `.env.example` masih SQLite; pastikan koneksi aktif sebelum menjalankan perintah DB. Jangan mengubah data produksi. Mulai dari temuan P0/P1, terutama procedure `sp_hitung_ulang_penjualan` yang dipanggil tiga trigger tetapi tidak ditemukan, tiga margin aktif sekaligus, dan schema bisnis yang belum disimpan sebagai migration/SQL di repo. Jalankan query read-only atau gunakan database test sebelum mengubah stored procedure/trigger; konfirmasi rencana perubahan sebelum migrasi data yang destruktif.
