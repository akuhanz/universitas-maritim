# Prompt Backend (OpenCode)

Disusun dari draf prompt saat pengerjaan. Cocokkan dengan riwayat asli, lalu hapus yang tidak dipakai.
Fitur baru direncanakan di mode Plan, lalu dikerjakan di mode Build.

### 1. Migration dan model
```
Baca AGENTS.md, docs/PRD.md, dan app/Support/PortalDummyData.php.
Susun rencana migration dan model beserta relasinya sesuai bagian Data
di PRD, termasuk kolom role di users. Daftarkan field data contoh yang
tidak ada di PRD, jangan ditambahkan.
```
Koreksi: role lewat migration baru, user_id pakai restrictOnDelete, rector_name dan rector_photo di settings.

### 2. Seeder dan halaman publik dari database
```
Buat seeder berita, pengumuman, program studi, fasilitas, pelatihan
bahari, dan jadwal kapal dari PortalDummyData, hanya field di PRD.
Seeder harus aman dijalankan berulang (updateOrCreate).
Lalu ubah halaman publik agar membaca dari database, pertahankan
filter dan paginasi, dan sederhanakan bagian yang fieldnya tidak ada.
Jangan baca .env dan jangan jalankan migrate:fresh.
```
Koreksi: jangan set password lewat command line.

### 3. Login dan hak akses
```
Buat login dan logout admin memakai autentikasi bawaan Laravel tanpa
package baru, tanpa registrasi publik, dengan pembatasan percobaan login.
Buat layout admin dan dashboard sesuai design/. Terapkan hak akses admin
dan editor sesuai PRD. Jangan buat CRUD dulu. Tambahkan test.
```

### 4. CRUD Pelatihan Bahari
```
Buat CRUD Pelatihan Bahari di admin, khusus role admin, sesuai design/.
Ada pencarian, paginasi, form tambah dan ubah, konfirmasi hapus, unggah
gambar (JPG/PNG/WebP maks 2 MB) lewat filesystem disk Laravel, slug unik
otomatis, dan validasi Form Request sesuai PRD. Tambahkan test.
```

### 5. CRUD Jadwal Kapal Latih
```
Buat CRUD Jadwal Kapal Latih di admin, khusus admin, hanya kolom PRD.
Pelatihan dipilih lewat dropdown, status 4 pilihan, end_date tidak boleh
sebelum start_date. Ada pencarian, filter status, paginasi, dan konfirmasi hapus.
```

### 6. CRUD Berita dan Pengumuman
```
Buat CRUD Berita dan Pengumuman untuk admin DAN editor. user_id diisi dari
akun yang login, slug unik dan dipertahankan saat ubah, berita bisa unggah
gambar. Tambahkan test, editor tetap 403 di modul khusus admin.
```

### 7. CRUD Program Studi dan Fasilitas
```
Buat CRUD Program Studi dan Fasilitas, khusus admin, hanya kolom PRD.
Fasilitas bisa unggah gambar. Degree pakai select D3/D4/S1.
```

### 8. Pengaturan dan Pengguna
```
Buat dua modul khusus admin: Pengaturan (rector_name, rector_photo,
sambutan, visi, misi) dan Pengguna (CRUD role admin/editor). Admin tidak
bisa menghapus atau menurunkan role akunnya sendiri. Pengguna yang punya
berita/pengumuman tidak bisa dihapus.
```

### 9. Pencarian di PostgreSQL (cek apakah dijalankan)
```
Buat semua pencarian admin tidak membedakan huruf besar/kecil di MySQL
maupun PostgreSQL (misalnya dengan whereLike). Jalankan test.
```

### 10. Persiapan Vercel
```
Siapkan proyek untuk deploy ke Vercel dengan runtime vercel-php@0.8.0:
api/index.php, vercel.json, .vercelignore, aset Vite tersaji, file
sementara ke /tmp, log ke stderr, sesi dan cache tanpa file lokal,
percaya proxy Vercel, daftar environment variable tanpa nilai rahasia.
```

## Perbaikan manual dibantu Claude
- Kurung `]` yang hilang di PortalDummyData.php.
- vercel.json: output dipindah ke folder dist karena index.php terunduh.
- APP_MAINTENANCE_DRIVER diubah ke file untuk mengatasi error 500.
