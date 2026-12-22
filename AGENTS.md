# AGENTS.md: Portal Universitas Maritim Samudra Khatulistiwa

Baca `docs/PRD.md` sebelum mengerjakan apa pun.

## Teknologi
- Laravel 13, Blade, Tailwind CSS (lewat Vite), Alpine.js.
- MySQL di lokal, PostgreSQL (Supabase) untuk online. Deploy di Vercel.

## Aturan kerja
- Kerjakan satu fitur per permintaan. Jelaskan rencana sebelum mengubah file.
- Ikuti desain di folder `design/`.
- Gunakan migration, seeder, dan Eloquent. Hindari query khusus satu database.
- Validasi di server memakai Form Request.
- Hak akses memakai middleware atau Policy (admin dan editor).
- Komponen Blade dipakai ulang (layout, navbar, footer, kartu).
- Teks antarmuka berbahasa Indonesia.
- Setelah mengubah backend, jalankan `php artisan test`.

## Larangan
- Jangan menulis API key, password, atau isi `.env` ke file yang masuk Git.
- Jangan menjalankan `migrate:fresh` atau menghapus file tanpa persetujuan.
- Jangan menambah package baru tanpa menjelaskan alasannya.
