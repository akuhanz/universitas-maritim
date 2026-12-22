<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rector = [
            'name' => 'Prof. Dr. Capt. Hendra Wijaya, M.Mar.',
            'role' => 'Rektor Universitas Maritim Samudra Khatulistiwa',
            'image' => 'images/rektor_portrait.jpg',
            'headline' => 'Menjaga Tradisi Bahari, Memimpin Inovasi Kelautan Nusantara',
            'paragraphs' => [
                'Sebagai negara kepulauan di jantung khatulistiwa, masa depan konektivitas dan ekonomi biru Indonesia bergantung pada kesiapan sumber daya manusia maritim yang tangguh, berintegritas, dan menguasai teknologi pelayaran mutakhir.',
                'Universitas Maritim Samudra Khatulistiwa memadukan kedisiplinan karakter kepelautan dengan kurikulum teknik kelautan modern, praktik langsung di atas kapal latih, serta riset ekosistem laut tropis yang berkelanjutan.',
            ],
            'stats' => [
                ['value' => '12.400+', 'label' => 'Alumni Perwira & Ahli Laut', 'color' => 'text-primary'],
                ['value' => '94%', 'label' => 'Keterserapan Industri Pelayaran', 'color' => 'text-secondary'],
                ['value' => '3 Kapal', 'label' => 'Armada Latih Aktif', 'color' => 'text-primary'],
            ],
        ];

        $vision = 'Menjadi pusat unggulan pendidikan, pelatihan, dan riset kemaritiman berstandar internasional di kawasan Asia Tenggara yang melahirkan insan bahari profesional, beretika, dan berwawasan kelestarian samudra pada tahun 2035.';

        $missions = [
            [
                'icon' => 'school',
                'title' => 'Pendidikan Berstandar IMO',
                'description' => 'Menyelenggarakan pendidikan vokasi dan sarjana kelautan sesuai konvensi keselamatan pelayaran global.',
            ],
            [
                'icon' => 'directions_boat',
                'title' => 'Pelatihan Berbasis Armada',
                'description' => 'Mengintegrasikan praktik berlayar dan simulasi anjungan digital bagi seluruh taruna dan peserta diklat.',
            ],
            [
                'icon' => 'biotech',
                'title' => 'Riset Ekonomi Biru',
                'description' => 'Mengembangkan inovasi kapal ramah lingkungan, logistik pelabuhan cerdas, dan konservasi laut tropis.',
            ],
            [
                'icon' => 'handshake',
                'title' => 'Kemitraan Industri Maritim',
                'description' => 'Memperkuat jejaring penempatan kerja dengan perusahaan pelayaran nasional dan internasional.',
            ],
        ];

        $studyPrograms = [
            [
                'icon' => 'navigation',
                'badge' => 'D4 / S1 Terapan • Unggul',
                'name' => 'Teknologi Rekayasa Operasi Kapal',
                'description' => 'Membekali taruna dengan kompetensi navigasi modern, olah gerak kapal, dan sertifikasi Ahli Nautika Tingkat III.',
                'href' => '#program-studi',
            ],
            [
                'icon' => 'engineering',
                'badge' => 'D4 / S1 Terapan • Unggul',
                'name' => 'Teknologi Rekayasa Permesinan Kapal',
                'description' => 'Fokus pada sistem propulsi diesel, otomasi kamar mesin, dan pemeliharaan kelistrikan kapal niaga.',
                'href' => '#program-studi',
            ],
            [
                'icon' => 'local_shipping',
                'badge' => 'S1 • Baik Sekali',
                'name' => 'Manajemen Pelabuhan & Logistik Maritim',
                'description' => 'Menguasai rantai pasok laut, tata kelola terminal peti kemas, kepabeanan, dan hukum niaga maritim.',
                'href' => '#program-studi',
            ],
            [
                'icon' => 'waves',
                'badge' => 'S1 • Baik Sekali',
                'name' => 'Oseanografi & Rekayasa Kelautan',
                'description' => 'Mempelajari hidrografi, dinamika arus khatulistiwa, serta perancangan struktur lepas pantai berkelanjutan.',
                'href' => '#program-studi',
            ],
        ];

        $maritimeCourses = [
            [
                'category' => 'Keselamatan Laut',
                'badge_variant' => 'teal',
                'duration_days' => 5,
                'title' => 'Basic Safety Training (BST) Angkatan XLII',
                'description' => 'Pelatihan wajib dasar keselamatan diri di laut, pemadaman kebakaran kapal, dan teknik bertahan hidup. Mulai 12 Januari 2027.',
                'quota_remaining' => 18,
                'quota' => 25,
                'href' => '#pelatihan-bahari',
            ],
            [
                'category' => 'Navigasi Elektronik',
                'badge_variant' => 'teal',
                'duration_days' => 4,
                'title' => 'Electronic Chart Display (ECDIS)',
                'description' => 'Sertifikasi operasional peta navigasi elektronik dan perencanaan rute pelayaran aman di simulator anjungan. Mulai 19 Januari 2027.',
                'quota_remaining' => 12,
                'quota' => 16,
                'href' => '#pelatihan-bahari',
            ],
            [
                'category' => 'Kepelautan Medis',
                'badge_variant' => 'gold',
                'duration_days' => 3,
                'title' => 'Medical First Aid (MFA) di Atas Kapal',
                'description' => 'Penanganan darurat medis awak kapal selama pelayaran jarak jauh dan koordinasi evakuasi maritim. Mulai 26 Januari 2027.',
                'quota_remaining' => 4,
                'quota' => 20,
                'href' => '#pelatihan-bahari',
            ],
        ];

        $featuredNews = [
            'image' => 'images/berita_utama.jpg',
            'image_alt' => 'Taruna Universitas Maritim Samudra Khatulistiwa dalam simposium maritim internasional',
            'category' => 'Kegiatan Akademik',
            'published_at' => '18 Desember 2026',
            'title' => 'Simposium Maritim Khatulistiwa 2026 Bahas Dekarbonisasi Armada Pelayaran Nusantara',
            'excerpt' => 'Ratusan akademisi, regulator pelabuhan, dan taruna menghadiri forum tahunan untuk merumuskan standar bahan bakar rendah emisi pada kapal niaga regional.',
            'href' => '#berita',
        ];

        $secondaryNews = [
            [
                'published_at' => '11 Desember 2026',
                'title' => 'KM Latih Khatulistiwa I Rampungkan Pelayaran Praktik Lintas Selat Karimata',
                'href' => '#berita',
            ],
            [
                'published_at' => '4 Desember 2026',
                'title' => 'Penandatanganan Nota Kesepahaman Beasiswa Ikatan Dinas dengan PT Pelindo Regional',
                'href' => '#berita',
            ],
        ];

        $announcements = [
            [
                'published_at' => '21 Desember 2026',
                'title' => 'Pembukaan Seleksi Penerimaan Taruna Baru Jalur Prestasi Gelombang I Tahun Akademik 2027/2028',
                'is_new' => true,
                'href' => '#pengumuman',
            ],
            [
                'published_at' => '16 Desember 2026',
                'title' => 'Jadwal Keberangkatan Kapal Latih KM Khatulistiwa II Periode Januari 2027',
                'is_new' => false,
                'href' => '#pengumuman',
            ],
            [
                'published_at' => '9 Desember 2026',
                'title' => 'Perpanjangan Batas Waktu Unggah Dokumen Sertifikat Kesehatan Pelaut (Medical Check-Up)',
                'is_new' => false,
                'href' => '#pengumuman',
            ],
            [
                'published_at' => '2 Desember 2026',
                'title' => 'Kalender Libur Natal & Tahun Baru serta Layanan Administrasi Terpadu Kampus',
                'is_new' => false,
                'href' => '#pengumuman',
            ],
        ];

        $facilities = [
            [
                'image' => 'images/fasilitas_simulator.jpg',
                'image_alt' => 'Full-Mission Bridge Simulator anjungan kapal modern',
                'category' => 'Laboratorium Navigasi',
                'name' => 'Full-Mission Bridge Simulator',
                'description' => 'Simulator anjungan kapal 360 derajat dengan skenario cuaca ekstrem, navigasi selat sempit, dan integrasi radar ARPA/ECDIS.',
            ],
            [
                'image' => 'images/fasilitas_kolam_latih.jpg',
                'image_alt' => 'Kolam Latih Keselamatan Laut dalam ruangan',
                'category' => 'Pusat Keselamatan',
                'name' => 'Kolam Latih Keselamatan Laut',
                'description' => 'Fasilitas kolam dalam ruangan berstandar internasional lengkap dengan dewi-dewi sekoci penolong dan simulasi gelombang.',
            ],
            [
                'image' => 'images/fasilitas_lab_mesin.jpg',
                'image_alt' => 'Laboratorium Teknik dan Mesin Kapal',
                'category' => 'Laboratorium Teknika',
                'name' => 'Lab Teknik & Mesin Kapal',
                'description' => 'Bengkel permesinan diesel utama, sistem kendali otomasi kamar mesin, dan instalasi kelistrikan kapal niaga modern.',
            ],
        ];

        return view('beranda', compact(
            'rector',
            'vision',
            'missions',
            'studyPrograms',
            'maritimeCourses',
            'featuredNews',
            'secondaryNews',
            'announcements',
            'facilities',
        ));
    }
}
