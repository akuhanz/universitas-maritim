# PRD: Portal Universitas Maritim Samudra Khatulistiwa

Proyek 13, UAS Praktik Web (Sistem Informasi Kota Cerdas, Semester III).
Nama institusi bersifat fiktif. Batas pengumpulan: 29 Desember 2026.

## 1. Latar belakang dan tujuan

Calon mahasiswa dan taruna membutuhkan satu tempat untuk melihat profil kampus, berita, pelatihan bahari, dan jadwal kapal latih. Portal ini menyediakan halaman publik dan panel admin untuk mengelola isinya.

## 2. Pengguna dan hak akses

| Modul | Pengunjung | Editor | Admin |
|---|---|---|---|
| Halaman publik | Lihat | Lihat | Lihat |
| Berita | Lihat | CRUD | CRUD |
| Pengumuman | Lihat | CRUD | CRUD |
| Program studi | Lihat | Tidak | CRUD |
| Fasilitas | Lihat | Tidak | CRUD |
| Pelatihan bahari | Lihat | Tidak | CRUD |
| Jadwal kapal latih | Lihat | Tidak | CRUD |
| Sambutan dan visi-misi | Lihat | Tidak | Ubah |
| Manajemen pengguna | Tidak | Ditolak (403) | CRUD |

Tidak ada registrasi publik. Akun dibuat oleh admin atau seeder.

## 3. Fitur publik

- **Beranda:** hero, sambutan rektor, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, pelatihan terdekat, dan footer.
- **Berita dan pengumuman:** daftar berpaginasi dan halaman detail dengan URL slug.
- **Program studi dan fasilitas:** daftar dan detail.
- **Pelatihan bahari (modul khusus):** daftar berpaginasi, filter kategori, dan detail pelatihan.
- **Jadwal kapal latih (modul khusus):** tabel jadwal dengan filter bulan dan status.

## 4. Fitur admin

- Login dan logout.
- Dashboard berisi jumlah data tiap modul.
- CRUD sesuai hak akses, dengan pencarian, paginasi, dan konfirmasi hapus.
- Unggah gambar untuk berita, fasilitas, dan pelatihan.

## 5. Data

Semua tabel memiliki `id`, `created_at`, dan `updated_at`.

| Tabel | Kolom utama |
|---|---|
| `users` | name, email (unik), password, role (admin/editor) |
| `news` | user_id, title, slug (unik), content, image, published_at |
| `announcements` | user_id, title, slug (unik), content, published_at |
| `study_programs` | name, slug (unik), degree, description |
| `facilities` | name, slug (unik), description, image |
| `maritime_courses` | title, slug (unik), category, description, requirements, duration_days, quota, image, is_published |
| `ship_schedules` | maritime_course_id, ship_name, departure_port, start_date, end_date, status |
| `settings` | key (unik), value (sambutan, visi, misi) |

Relasi: satu `user` memiliki banyak berita dan pengumuman. Satu `maritime_course` memiliki banyak `ship_schedules`.

Status jadwal: `dijadwalkan`, `berlangsung`, `selesai`, `dibatalkan`.

## 6. Aturan validasi

- Semua input divalidasi di server.
- Judul dan nama wajib diisi, maksimal 150 karakter.
- Slug dibuat otomatis dan unik.
- Gambar berformat JPG, PNG, atau WebP, maksimal 2 MB.
- `quota` dan `duration_days` berupa bilangan bulat minimal 1.
- `end_date` tidak boleh sebelum `start_date`.

## 7. Kebutuhan teknis

- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL di lokal, PostgreSQL (Supabase) untuk online.
- Gambar online disimpan di Supabase Storage, dan Data API Supabase dinonaktifkan.
- Deploy di Vercel.
- Tampilan rapi pada lebar 360 px dan 1366 px.
- `.env`, API key, dan password tidak diunggah ke GitHub.

## 8. Pengujian minimal

1. Admin dapat login.
2. Pengunjung diarahkan ke login saat membuka halaman admin.
3. Editor ditolak (403) pada manajemen pengguna.
4. Admin dapat menambah pelatihan bahari.
5. Jadwal dengan `end_date` sebelum `start_date` ditolak.
6. Slug berita tetap unik walaupun judulnya sama.

## 9. Kriteria selesai

- [ ] Semua fitur publik dan admin di atas berjalan.
- [ ] Hak akses admin dan editor sesuai tabel.
- [ ] Modul khusus tampil di halaman publik dan bisa dikelola lewat CRUD.
- [ ] `php artisan test` lulus.
- [ ] `php artisan migrate --seed` berhasil di PostgreSQL.
- [ ] URL Vercel dapat diakses, dan fitur publik serta admin berfungsi.
- [ ] Bukti (prompt dan tangkapan layar) tersimpan di `docs/`.

## 10. Di luar cakupan

Pendaftaran pelatihan online, pembayaran, akun mahasiswa, dan pelacakan posisi kapal.
