# Catatan Revisi Desain

Proyek 13: Portal Universitas Maritim Samudra Khatulistiwa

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
