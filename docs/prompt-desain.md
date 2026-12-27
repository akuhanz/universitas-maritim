# Prompt Desain Stitch: Universitas Maritim Samudra Khatulistiwa

## Prompt 1: gaya dan beranda

```
Desain website portal "Universitas Maritim Samudra Khatulistiwa" dalam Bahasa Indonesia.
Gaya: modern, bersih, bernuansa maritim. Warna utama biru navy #0B2545, aksen teal #13807A
dan emas #E0A526, latar putih. Font Inter. Akan dibangun dengan Tailwind CSS.

Buat halaman Beranda versi desktop (1366 px) dengan urutan:
1. Navbar: Beranda, Berita, Pengumuman, Program Studi, Fasilitas, Pelatihan Bahari, Jadwal Kapal
2. Hero dengan foto kapal latih, judul, dan tombol "Lihat Pelatihan Bahari"
3. Sambutan rektor
4. Visi dan misi
5. Program studi (kartu)
6. Pelatihan bahari terdekat (kartu: kategori, durasi, kuota)
7. Berita terbaru dan daftar pengumuman
8. Fasilitas
9. Footer
```

## Prompt 2: halaman publik lain

Kirim satu per satu.

```
Dengan gaya yang sama, buat halaman Pelatihan Bahari: filter kategori, kartu pelatihan, dan paginasi.
```
```
Dengan gaya yang sama, buat halaman Detail Pelatihan: gambar, deskripsi, persyaratan, durasi, kuota, dan jadwal kapal terkait.
```
```
Dengan gaya yang sama, buat halaman Jadwal Kapal Latih: filter bulan dan status, tabel berisi nama kapal, pelatihan, pelabuhan, tanggal mulai, tanggal selesai, dan status.
```
```
Dengan gaya yang sama, buat halaman daftar Berita dengan paginasi dan halaman Detail Berita. Buat juga daftar dan detail Pengumuman, Program Studi, serta Fasilitas.
```

## Prompt 3: admin

```
Dengan warna yang sama, buat halaman Login admin, Dashboard dengan sidebar dan jumlah data tiap modul, tabel daftar Pelatihan Bahari (cari, tambah, ubah, hapus, paginasi), dan form tambah pelatihan.
```

## Revisi (minimal dua kali)

## Revisi 1: Jadwal Kapal Latih menjadi kartu di mobile

**Prompt:**
Di halaman publik Jadwal Kapal Latih, tampilan di bawah 768 px jangan memakai tabel yang harus digeser. Ganti dengan kartu satu kolom: nama kapal, pelatihan, pelabuhan, tanggal mulai dan selesai, serta badge status. Di 768 px ke atas tetap tabel.

**Perubahan:** Tabel pada layar kecil diganti menjadi kartu.

**Alasan:** Agar semua detail jadwal terbaca tanpa menggeser ke samping.

**Tahap:** Implementasi kode (OpenCode).

**Bukti:** Sebelum: revisi-1-sebelum-jadwal-kapal-mobile.png. Sesudah: revisi-1-sesudah-jadwal-kapal-mobile.png.

## Revisi 2: Keterbacaan dan kerapian

**Prompt:**
Perbesar kontras teks di hero, samakan ukuran kartu, dan tampilkan status jadwal sebagai badge berwarna.

**Perubahan:** Teks hero dibuat lebih kontras, ukuran kartu diseragamkan, dan status jadwal ditampilkan sebagai badge berwarna.

**Alasan:** Agar judul mudah dibaca, susunan kartu rapi, dan status jadwal cepat dikenali.

**Bukti:** Hanya tampilan sesudah revisi. Tampilan sebelum revisi tidak sempat didokumentasikan.

## Catatan implementasi

Di Stitch, desain mobile dibuat untuk halaman Beranda. Halaman lainnya disesuaikan menjadi responsif pada tahap implementasi kode.
