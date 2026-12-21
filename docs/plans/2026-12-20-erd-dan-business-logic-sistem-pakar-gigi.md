# Plan ERD & Business Logic Sistem Pakar Gigi

> **Untuk implementasi:** kerjakan task berurutan, satu task satu commit kecil, jangan lompat ke UI sebelum skema + mesin inferensi teruji.

**Goal:** Memperluas ERD dari 2 tabel master (`gejalas`, `rules`) menjadi domain utuh Klinik Dental Drg. Margareth: login admin saja (pasien tanpa akun), screening Forward Chaining yang bisa ditelusuri, riwayat konsultasi, dan janji temu anti-bentrok.

**Architecture:** Laravel monolith, database relasional ternormalisasi (MySQL di client, SQLite untuk lokal/VM — skema harus portabel di keduanya). Mesin inferensi dipisah sebagai service (`ForwardChainingService`) yang membaca rule aktif dari database, mencatat jejak rule terpicu ke konsultasi. Tabel/kolom hanya dibuat kalau datanya memang perlu disimpan; nilai tetap masuk config, bukan database.

**Tech Stack:** Laravel 12, PHP 8.2+, MySQL (phpMyAdmin) / SQLite, Blade + Bootstrap CDN, autentikasi bawaan Laravel.

---

## 1. Goals yang Diperjelas

Tiga lapis tujuan, urut prioritas:

1. **Skripsi (inti):** Forward Chaining IF-THEN yang sesungguhnya — fakta gejala → rule terpicu (boleh berantai lewat fakta turunan) → kesimpulan + alasan yang bisa ditelusuri (`konsultasi_rules`). Bukan voting suara terbanyak seperti kode sekarang.
2. **Pasien:** screening mandiri dari HP tanpa login, paham rekomendasi awal + langkah berikutnya, lalu mengajukan janji temu. Hasil adalah **rekomendasi awal, bukan diagnosis final**; keputusan tindakan tetap pada pemeriksaan langsung drg. Margareth. Disclaimer ini wajib tampil di halaman hasil.
3. **Operasional klinik:** setiap screening tercatat, pengajuan janji temu datanya lengkap dan slotnya tidak bentrok, drg. Margareth tinggal konfirmasi via WhatsApp tanpa tanya-jawab ulang.

**Non-goals:** rekam medis penuh, pembayaran, antrean walk-in, resep, multi-klinik. Janji temu adalah fitur pendukung; fokus penilaian tetap Forward Chaining.

**Asumsi yang masih perlu konfirmasi client** (skema di bawah sudah mendukung dua-duanya, tidak mengunci):

- Hasil ketiga `perlu_pemeriksaan` saat gejala bertabrakan/tidak cukup (rekomendasi kami), vs wajib biner penambalan/pencabutan.
- Hari & jam praktik pasti (brief menyebut slot 09:00–16:00, hari belum disebut).
- Nomor WhatsApp klinik untuk konfirmasi.

## 2. Pendekatan yang Dipertimbangkan

| Pendekatan | Isi | Putusan |
|---|---|---|
| A. Minimal | Tambah tabel `janji_temu` saja sesuai brief awal, data pasien diduplikasi di situ, rule tetap 1 gejala | Ditolak: riwayat konsultasi tidak tersimpan, data pasien tidak konsisten, mesin tetap voting |
| **B. Domain ternormalisasi ramping** | Konsultasi (data pasien nempel), rule multi-kondisi + fakta turunan, janji temu terhubung konsultasi, login admin saja — 8 tabel, tanpa tabel yang datanya bisa diturunkan/ditaruh di config | **Dipilih:** menjawab goals skripsi + operasional, tetap sederhana untuk 1 klinik |
| C. Rekam medis penuh | Tambah odontogram, tindakan, pembayaran, resep | Ditolak (YAGNI): di luar brief & fokus skripsi |

## 3. Masalah di Skema/Kode Sekarang

- `rules.gejala_id` string (`G01`) tanpa foreign key, 1 rule = 1 gejala → tidak bisa `IF G01 AND G02`.
- `DiagnosaController` menghitung suara terbanyak; seri 2-2 (mis. G01+G02 vs G04+G05 abses) dimenangkan penambalan karena urutan rule. Berbahaya secara medis.
- Data pasien lewat URL query + hidden field, tidak tersimpan; nomor registrasi hanya hash nama.
- `DatabaseSeeder` tidak memanggil `GejalaSeeder`/`RuleSeeder` → install fresh kuesioner kosong.
- Belum ada: konsultasi, janji temu, autentikasi admin.

## 4. ERD

Prinsip: tabel/kolom hanya dibuat kalau datanya diinput/diubah user, perlu di-query, dan tidak bisa diturunkan dari data lain. Yang bisa dihitung atau tetap (nama klinik, no WhatsApp, durasi slot, buffer, batas booking) masuk `config/klinik.php`/`.env`, bukan database. Total **8 tabel**.

| Kelompok data | Isi | Tempat |
|---|---|---|
| Master data (dikelola admin, berubah lewat CRUD) | `gejalas`, `rules`, `rule_kondisis` | Database |
| Data transaksi (lahir dari aktivitas pasien/admin) | `konsultasis`, `konsultasi_gejala`, `konsultasi_rules`, `janji_temus` | Database |
| Data sistem | `users` (akun admin) | Database |
| Data statis (tetap, jarang berubah, tidak diedit dari dashboard) | jadwal praktik, tanggal libur, durasi slot, buffer, batas booking, nama/alamat/WhatsApp klinik | `config/klinik.php` / `.env` |
| Data turunan (bisa dihitung) | jam selesai janji temu, slot tersedia, alasan hasil, statistik laporan | Dihitung saat ditampilkan, tidak disimpan |

Pengecualian data turunan yang tetap disimpan: `konsultasis.hasil` dan `tingkat_urgensi`, karena kesimpulan akhir harus tetap sama walau rule diedit setelahnya, dan urgensi dipakai untuk urutan/filter inbox admin.

```mermaid
erDiagram
    konsultasis ||--o{ konsultasi_gejala : "gejala dipilih"
    gejalas ||--o{ konsultasi_gejala : "dipilih"
    konsultasis ||--o{ konsultasi_rules : "jejak inferensi"
    rules ||--o{ konsultasi_rules : "terpicu"
    rules ||--o{ rule_kondisis : "kondisi IF"
    gejalas ||--o{ rule_kondisis : "kondisi gejala"
    konsultasis ||--o{ janji_temus : "mengajukan, maks 1 aktif"
```

`users` berdiri sendiri tanpa relasi (admin cuma satu). Jadwal praktik & hari libur statis, jadi masuk `config/klinik.php`, bukan tabel.

### 4.1 Akses MVP (login admin saja)

Yang login hanya admin (drg. Margareth), pasien aktor publik tanpa akun. Tanpa tabel roles: tabel `users` bawaan Laravel apa adanya, isinya cuma akun admin, jadi login = admin. Cek status janji temu pakai kode registrasi + no HP.

### 4.2 Konsultasi (data pasien nempel di sini)

Tidak ada tabel `pasiens` terpisah: pasien tanpa akun, tiap screening adalah satu kejadian, jadi nama/no HP/alamat disimpan langsung di konsultasi sebagai data saat itu. Riwayat per pasien dicari dari `no_hp`.

**`konsultasis`**: `id`, `kode_registrasi` varchar(24) unique (format `REG-YYYYMMDD-XXXXXXXX`, 8 karakter acak — kunci membuka hasil/cek status, tidak boleh gampang ditebak), `nama` varchar(100), `no_hp` varchar(20) index (dinormalisasi `08…` → `628…` untuk link `wa.me`), `alamat` text, `hasil` varchar(30) index (`penambalan`|`pencabutan`|`perlu_pemeriksaan`), `tingkat_urgensi` varchar(20) (`merah`|`kuning`|`hijau`), timestamps. Alasan hasil tidak disimpan dobel — diambil dari `penjelasan` rule yang terpicu.

**`konsultasi_gejala`**: `konsultasi_id` FK cascade, `gejala_id` FK restrict, PK gabungan. Tanpa kolom snapshot: gejala yang sudah dipakai tidak dihapus (cukup `is_active=false`).

**`konsultasi_rules`** (jejak Forward Chaining, bukti penelusuran skripsi): `id`, `konsultasi_id` FK cascade, `rule_id` FK restrict, `urutan_terpicu` unsigned int. Fakta turunan tidak perlu tabel sendiri — kelihatan dari rule bertipe `fakta` di jejak ini. Kesimpulan akhir tetap utuh di `konsultasis.hasil` walau rule nanti diedit.

### 4.3 Basis pengetahuan (gejala & rules)

**`gejalas`**: `id`, `kode_gejala` varchar(10) unique, `nama_gejala`, `is_red_flag` boolean default false, `is_active` boolean default true, timestamps. Urutan tampil dari `kode_gejala`.

**`rules`**: `id`, `kode_rule` varchar(10) unique, `tipe_hasil` varchar(20) (`fakta`|`keputusan`), `kode_fakta_hasil` varchar(30) nullable (wajib jika `tipe_hasil=fakta`), `keputusan` varchar(30) nullable (wajib jika `tipe_hasil=keputusan`), `prioritas` unsigned int default 0, `penjelasan` text, `is_active` boolean default true, timestamps. Kolom lama `gejala_id` + `hasil_keputusan` dihapus setelah data dipindah ke `rule_kondisis`.

**`rule_kondisis`**: `id`, `rule_id` FK cascade, `tipe` varchar(20) (`gejala`|`fakta`), `gejala_id` FK nullable cascade, `kode_fakta` varchar(30) nullable, timestamps. Unique (`rule_id`,`tipe`,`gejala_id`,`kode_fakta`). Semua kondisi dalam satu rule bersifat AND; tepat satu dari `gejala_id`/`kode_fakta` terisi sesuai `tipe`; rule aktif minimal 1 kondisi.

Contoh rule (finalnya wajib divalidasi drg. Margareth):

| Kode | IF | THEN | Prioritas |
|---|---|---|---|
| R01 | G01 AND G02 | keputusan `penambalan` | 10 |
| R02 | G03 | keputusan `penambalan` | 10 |
| R03 | G08 | keputusan `penambalan` | 10 |
| R04 | G04 AND G05 | fakta `INFEKSI_BERAT` | 50 |
| R05 | fakta `INFEKSI_BERAT` | keputusan `pencabutan` | 90 |
| R06 | G06 | keputusan `pencabutan` | 90 |
| R07 | G07 | keputusan `pencabutan` | 80 |
| R08 | G04 | keputusan `pencabutan` | 70 |

### 4.4 Janji temu

Jadwal praktik (Senin–Sabtu 09.00–17.00, asumsi awal dari brief) dan daftar tanggal libur adalah nilai statis di `config/klinik.php`, bukan tabel — admin tidak mengubahnya lewat dashboard di MVP. Durasi slot 60 menit, kuota 1 pasien/slot, buffer, dan batas booking juga di config yang sama.

**`janji_temus`**: `id`, `konsultasi_id` FK restrict (maks 1 janji **aktif** per konsultasi; ditolak/dibatalkan/tidak hadir boleh ajukan lagi tanpa screening ulang), `tanggal` date, `jam_mulai` time (jam selesai = jam mulai + durasi slot, tidak disimpan), `status` varchar(30) index default `menunggu_konfirmasi` (`menunggu_konfirmasi`|`dikonfirmasi`|`ditolak`|`dibatalkan`|`selesai`|`tidak_hadir`), intake: `alergi_obat` varchar(255) nullable, `penyakit_penyerta` varchar(255) nullable, `lokasi_gigi` varchar(100) nullable; `catatan_klinik` text nullable (termasuk alasan penolakan), `dikonfirmasi_at` timestamp nullable, timestamps. Index (`tanggal`,`status`), (`tanggal`,`jam_mulai`), `konsultasi_id`. Data pasien diambil dari konsultasi, tidak diduplikasi.

Anti-bentrok slot: cek ketersediaan + insert dalam satu transaksi `lockForUpdate`; slot aktif (`menunggu_konfirmasi`+`dikonfirmasi`) maksimal 1. Slot ditolak/dibatalkan bebas lagi, makanya tidak pakai unique index.

Semua FK ber-index; migration reversible; status/hasil string + enum di aplikasi (portabel MySQL/SQLite).

## 5. Business Logic

### 5.1 Mesin Forward Chaining (`ForwardChainingService`)

1. Fakta awal = kode gejala terpilih (minimal 1, semua harus gejala aktif yang valid).
2. Ulangi: cari rule aktif yang **semua** kondisinya terpenuhi oleh fakta saat ini dan belum pernah terpicu; picu berurutan dari prioritas tertinggi; hasil `fakta` ditambah ke fakta, hasil `keputusan` dicatat sebagai kandidat. Berhenti saat tidak ada rule baru terpicu.
3. Resolusi konflik: kandidat keputusan dengan prioritas tertinggi menang. Gejala red-flag (abses, sisa akar, goyang) menghasilkan prioritas pencabutan jauh di atas penambalan, sehingga gejala campuran tidak lagi seri seperti voting.
4. Jika tidak ada kandidat keputusan, atau prioritas tertinggi seri antar-keputusan berbeda → hasil `perlu_pemeriksaan` (jika client mewajibkan biner, titik ini yang diubah — skema tidak berubah).
5. `tingkat_urgensi`: `merah` jika ada gejala `is_red_flag` terpilih; `kuning` jika hasil `pencabutan`/`perlu_pemeriksaan` tanpa red-flag; `hijau` jika `penambalan`. Inbox janji temu admin diurutkan merah → kuning → hijau, lalu waktu pengajuan, supaya pasien urgent tidak ketumpuk di bawah tambal biasa.
6. Simpan konsultasi + gejala terpilih + jejak rule dalam satu transaksi. Halaman hasil membaca dari konsultasi tersimpan (akses via `kode_registrasi`), bukan dari input mentah.

### 5.2 Janji temu

- Hanya bisa diajukan dari konsultasi yang sudah ada; tanggal tidak boleh lampau; jam harus slot valid dari jadwal praktik di `config/klinik.php` dan bukan tanggal libur di config yang sama. Aturan slot dari `config/klinik.php`: buffer antar-pasien, booking paling lambat sekian jam sebelum jadwal, dan maksimal sekian hari ke depan.
- Form janji temu wajib mengisi intake singkat (alergi obat, penyakit penyerta/kondisi khusus, lokasi gigi) — penting untuk keamanan pencabutan dan supaya drg. tidak tanya ulang via WhatsApp.
- Satu no HP tidak boleh punya 2 janji temu aktif di tanggal yang sama.
- Transisi status: `menunggu_konfirmasi → dikonfirmasi | ditolak | dibatalkan`; `dikonfirmasi → selesai | tidak_hadir | dibatalkan`. Transisi lain ditolak.
- Konfirmasi oleh admin menghasilkan link `wa.me/<no_hp pasien>` berisi ringkasan jadwal + kode registrasi (pengiriman tetap manual oleh klinik, sesuai brief).
- Reminder H-1: panel admin menampilkan daftar janji temu besok yang `dikonfirmasi` dengan tombol WhatsApp pengingat (kirim manual, tanpa gateway berbayar di MVP); pasien membalas konfirmasi/batal, dan `tidak_hadir` tercatat untuk laporan.
- Pesan ke pasien setelah pengajuan: "Pengajuan terkirim! drg. Margareth akan mengonfirmasi via WhatsApp." + kode registrasi.

### 5.3 Akses & privasi

- Panel admin wajib login; tabel `users` hanya berisi akun admin, jadi login = admin. Pasien/guest hanya mengakses alur publik, cek status janji temu pakai kode registrasi + no HP.
- Data pasien tidak lagi lewat URL query; alur registrasi → kuesioner memakai session, hasil memakai `kode_registrasi` acak 8 karakter + rate-limit pada pencarian kode, supaya hasil screening orang lain tidak bisa ditebak urut.
- Akun admin (drg. Margareth) awal dibuat seeder dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`), tidak ada password hardcoded di repo.
- Gejala/rule yang sudah dipakai riwayat tidak dihapus fisik — dinonaktifkan (`is_active=false`) agar jejak konsultasi utuh.

## 6. Urutan Implementasi

### Task 1: Login admin
- Tanpa tabel roles dan tanpa kolom tambahan `users` — MVP login admin saja, pasien tanpa akun.
- Halaman login admin; semua route panel di belakang middleware `auth`.
- Seeder akun admin (drg. Margareth) dari `.env`.
- Test: guest tidak bisa membuka panel admin; admin bisa login.

### Task 2: Basis pengetahuan baru
- Migration perluasan `gejalas`; rombak `rules`; buat `rule_kondisis`; pindahkan data rule lama (1 gejala) menjadi 1 baris kondisi, lalu drop kolom lama.
- Seeder gejala G01–G08 (dengan red-flag) + rule §4.3; panggil dari `DatabaseSeeder` (perbaiki bug seeder kosong).
- Test: rule tanpa kondisi ditolak; kode gejala/rule duplikat ditolak.

### Task 3: Mesin Forward Chaining
- `app/Services/ForwardChainingService.php` sesuai §5.1, murni menerima koleksi gejala, mengembalikan hasil + urgensi + jejak.
- Test skenario wajib: G01+G02→penambalan; G08→penambalan; G04+G05→pencabutan via fakta turunan; G06→pencabutan; **G01+G02+G04+G05→pencabutan** (kasus seri voting lama); gejala tidak dikenal ditolak; tanpa gejala ditolak.

### Task 4: Konsultasi persisten
- Migration `konsultasis` (termasuk data pasien), `konsultasi_gejala`, `konsultasi_rules`.
- Alur pasien: form registrasi (session) → kuesioner → proses (transaksi simpan) → halaman hasil dari `kode_registrasi`, tampil jejak rule + urgensi + disclaimer, plus tombol cetak/unduh hasil (print view).
- Validasi: nama wajib, no HP format Indonesia, alamat wajib, minimal 1 gejala aktif.
- Test: konsultasi tersimpan lengkap dengan gejala terpilih + jejak rule; hasil akhir tidak berubah walau rule diedit setelahnya.

### Task 5: Janji temu
- Migration `janji_temus`. Jadwal praktik, tanggal libur, dan pengaturan klinik lain (nama, WhatsApp, durasi slot, buffer, batas booking) di `config/klinik.php`/`.env`, bukan tabel.
- Form janji temu di halaman hasil: intake singkat + tanggal + pilihan slot yang benar-benar tersedia (dihitung dari jadwal − libur − slot terisi − buffer, dibatasi aturan min/maks booking).
- Service booking transaksional anti-bentrok §4.4 + aturan §5.2.
- Test: slot penuh ditolak; slot batal bisa dipesan lagi; tanggal lampau/libur/mendadak/terlalu jauh ditolak; janji ganda no HP sama di hari sama ditolak; transisi status ilegal ditolak; pengajuan ulang dari konsultasi yang sama setelah ditolak berhasil, tapi 2 janji aktif dari 1 konsultasi ditolak.

### Task 6: Panel admin
- Login + dashboard ringkas; CRUD gejala & rules (termasuk kondisi AND); daftar/detail konsultasi; inbox janji temu urut urgensi (filter tanggal/status) dengan aksi konfirmasi/tolak/selesai/tidak hadir + tombol WhatsApp; daftar reminder H-1; laporan sederhana (jumlah screening, hasil terbanyak, konversi ke janji temu, jumlah tidak hadir — sekalian bahan evaluasi skripsi).
- Semua route panel di belakang login admin.
- Test: pasien/guest tidak bisa membuka panel admin maupun CRUD rules.

### Task 7: Verifikasi akhir
- `php artisan migrate:fresh --seed` bersih di SQLite dan MySQL; `php artisan test` hijau; alur manual pasien → hasil → janji temu → konfirmasi admin.
- Update README: cara install, akun awal, penjelasan metode Forward Chaining + contoh penelusuran rule (bahan skripsi).

## 7. Risiko & Catatan

- Rule medis final **wajib divalidasi drg. Margareth**; tabel §4.3 adalah usulan struktur, bukan keputusan medis.
- Jika client mewajibkan hasil biner, ubah langkah 4 §5.1 saja; ERD tidak berubah.
- MySQL client vs SQLite lokal: hindari fitur khusus salah satu (enum DB, partial index, generated column) agar migration yang sama jalan di keduanya.
