# Prompt Frontend

Disusun dari draf prompt saat pengerjaan. Cocokkan dengan riwayat asli, lalu hapus yang tidak dipakai.

## Antigravity IDE

### 1. Tes Stitch MCP
```
List my Stitch projects
```

### 2. Ekspor desain
```
Dari proyek Stitch "NAMA_PROYEK", ambil semua layar lewat MCP.
Simpan file HTML dan gambar screenshot tiap layar ke folder design/.
Beri nama sesuai halaman, misalnya beranda.html dan beranda.png.
Jangan ubah desain dan jangan buat kode Laravel dulu.
```

### 3. Lanjutkan unduhan setelah koneksi terputus
```
Server stitch sudah saya sambungkan ulang. Lanjutkan unduh HTML yang tersisa
satu per satu ke folder design/, lewati file yang sudah ada.
Untuk PNG, unduh screenshot asli dari Stitch. Kalau tidak bisa,
baru buat dengan render Edge headless dari HTML.
```

### 4. Layout dan beranda
```
Baca AGENTS.md, docs/PRD.md, dan folder design/.
Buat layout Blade publik (navbar dan footer sebagai komponen) dan halaman
Beranda sesuai desain, ditampilkan di route "/". Pakai Tailwind lewat Vite,
bukan CDN. Navbar mobile pakai Alpine.js. Pakai data contoh dulu.
Jelaskan rencanamu sebelum mengubah file.
```
Persetujuan: Setuju, pakai tambahan alpinejs dan label "Lihat Detail".

### 5. Halaman publik lain
```
Dengan layout dan komponen yang sama, buat halaman publik sesuai design/:
daftar dan detail Berita, Pengumuman, Program Studi, Fasilitas,
Pelatihan Bahari, serta Jadwal Kapal Latih.
Buat route bernama dan tautkan semua menu navbar, footer, dan tombol
di beranda. Pakai data contoh dulu. Jelaskan rencanamu sebelum mengubah file.
```

## OpenCode

### 6. Tombol Masuk (cek apakah dijalankan)
```
Tambahkan tautan "Masuk" di navbar (desktop dan menu mobile) menuju route
login. Kalau pengguna sudah login, ganti menjadi "Dashboard" menuju
admin.dashboard. Samakan gayanya dengan desain. Jalankan test. Jangan baca .env.
```

### 7. Cara mendaftar pelatihan
```
Di halaman detail pelatihan, tambahkan bagian "Cara Mendaftar": datang
ke bagian pelatihan kampus atau hubungi email resmi, beserta daftar
persyaratan yang sudah ada. Jangan buat form, tabel, atau package baru.
Pakai email contoh yang jelas fiktif. Jalankan test. Jangan baca .env.
```
