<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\News;
use App\Models\Setting;
use App\Models\ShipSchedule;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPublicContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::factory()->create(['role' => 'editor']);
        $this->seed(PortalContentSeeder::class);
    }

    public function test_seeder_mengisi_tanggal_dan_idempoten(): void
    {
        $this->assertSame(9, News::count());
        $this->assertSame(8, Announcement::count());
        $this->assertSame(6, StudyProgram::count());
        $this->assertSame(6, Facility::count());
        $this->assertSame(9, MaritimeCourse::count());
        $this->assertSame(8, ShipSchedule::count());
        $this->assertSame(5, Setting::count());
        $this->assertSame(0, News::whereNull('published_at')->count());
        $this->assertSame(0, Announcement::whereNull('published_at')->count());

        $this->seed(PortalContentSeeder::class);

        $this->assertSame(9, News::count());
        $this->assertSame(8, Announcement::count());
        $this->assertSame(8, ShipSchedule::count());
        $this->assertSame(5, Setting::count());
    }

    public function test_berita_dan_pengumuman_membaca_database_dengan_paginasi(): void
    {
        $news = News::orderByDesc('published_at')->orderByDesc('id')->firstOrFail();
        $announcement = Announcement::orderByDesc('published_at')->orderByDesc('id')->firstOrFail();

        $this->get('/berita')
            ->assertOk()
            ->assertViewHas('news', fn ($paginator) => $paginator->total() === 9
                && $paginator->perPage() === 6
                && $paginator->count() === 6)
            ->assertSee('Halaman 1 dari 2')
            ->assertSee($news->title);

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertViewHas('news', fn ($paginator) => $paginator->currentPage() === 2
                && $paginator->count() === 3);

        $this->get('/pengumuman')
            ->assertOk()
            ->assertViewHas('announcements', fn ($paginator) => $paginator->total() === 8
                && $paginator->perPage() === 6
                && $paginator->count() === 6)
            ->assertSee('8 Pengumuman Aktif')
            ->assertSee($announcement->title);
    }

    public function test_filter_program_studi_dan_pelatihan_menggunakan_field_prd(): void
    {
        $d4Program = StudyProgram::where('degree', 'D4')->firstOrFail();
        $nonD4Program = StudyProgram::where('degree', '!=', 'D4')->firstOrFail();

        $this->get('/program-studi?jenjang=D4')
            ->assertOk()
            ->assertViewHas('programs', fn ($programs) => $programs->count() === StudyProgram::where('degree', 'D4')->count())
            ->assertSee($d4Program->name)
            ->assertDontSee($nonD4Program->name);

        $category = MaritimeCourse::where('is_published', true)->firstOrFail()->category;
        $matchingCourse = MaritimeCourse::where('is_published', true)->where('category', $category)->firstOrFail();
        $otherCourse = MaritimeCourse::where('is_published', true)->where('category', '!=', $category)->firstOrFail();

        $this->get('/pelatihan-bahari?kategori='.urlencode($category))
            ->assertOk()
            ->assertViewHas('courses', fn ($paginator) => $paginator->total() === MaritimeCourse::where('is_published', true)->where('category', $category)->count()
                && $paginator->getCollection()->every(fn ($course) => $course->category === $category))
            ->assertSee($matchingCourse->title)
            ->assertDontSee($otherCourse->title);
    }

    public function test_filter_jadwal_kapal_menggunakan_bulan_dan_status(): void
    {
        $month = '2027-01';
        $status = 'dijadwalkan';

        $expected = ShipSchedule::query()
            ->where('start_date', '>=', $month.'-01')
            ->where('start_date', '<', '2027-02-01')
            ->where('status', $status)
            ->count();

        $this->assertGreaterThan(0, $expected);

        $this->get('/jadwal-kapal-latih?bulan='.$month.'&status='.$status)
            ->assertOk()
            ->assertViewHas('schedules', fn ($schedules) => $schedules->count() === $expected
                && $schedules->every(fn ($schedule) => $schedule->status === $status
                    && str_starts_with($schedule->start_date->format('Y-m'), $month)))
            ->assertSee('Januari 2027');
    }

    public function test_jadwal_kapal_mobile_memakai_kartu_dan_desktop_tetap_tabel(): void
    {
        $schedule = ShipSchedule::with('maritimeCourse')->firstOrFail();

        $html = $this->get('/jadwal-kapal-latih')
            ->assertOk()
            ->assertSee('name="bulan"', false)
            ->assertSee('name="status"', false)
            ->assertDontSee('overflow-x-auto', false)
            ->assertDontSee('min-w-[780px]', false)
            ->getContent();

        $mobileStart = strpos($html, '<div class="mt-gutter-lg flex flex-col gap-gutter-md md:hidden">');
        $desktopStart = strpos($html, '<div class="mt-gutter-lg hidden md:block');
        $this->assertNotFalse($mobileStart);
        $this->assertNotFalse($desktopStart);
        $this->assertGreaterThan($mobileStart, $desktopStart);

        $mobile = substr($html, $mobileStart, $desktopStart - $mobileStart);
        $desktop = substr($html, $desktopStart);

        $this->assertStringNotContainsString('<table', $mobile);
        $this->assertStringContainsString('<article', $mobile);

        foreach ([
            e($schedule->ship_name),
            e($schedule->maritimeCourse->title),
            e($schedule->departure_port),
            'Tanggal Mulai',
            \App\Support\PortalFormat::tanggal($schedule->start_date),
            'Tanggal Selesai',
            \App\Support\PortalFormat::tanggal($schedule->end_date),
            ShipSchedule::STATUSES[$schedule->status],
        ] as $needle) {
            $this->assertStringContainsString($needle, $mobile);
        }

        $this->assertStringContainsString('<table', $desktop);
        $this->assertStringContainsString(e($schedule->ship_name), $desktop);
    }

    public function test_halaman_detail_menampilkan_konten_database(): void
    {
        $article = News::firstOrFail();
        $announcement = Announcement::firstOrFail();
        $program = StudyProgram::firstOrFail();
        $facility = Facility::firstOrFail();
        $course = MaritimeCourse::where('is_published', true)->firstOrFail();
        $schedule = ShipSchedule::with('maritimeCourse')->firstOrFail();

        $this->get('/berita/'.$article->slug)->assertOk()->assertSee($article->title);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee($announcement->title);
        $this->get('/program-studi/'.$program->slug)->assertOk()->assertSee($program->name);
        $this->get('/fasilitas/'.$facility->slug)->assertOk()->assertSee($facility->name);
        $this->get('/pelatihan-bahari/'.$course->slug)
            ->assertOk()
            ->assertSee($course->title)
            ->assertSee('Cara Mendaftar')
            ->assertSee('Bagian Pelatihan')
            ->assertSee('pendaftaran.diklat@umsk.example')
            ->assertSee('Daftar Persyaratan');
        $this->get('/jadwal-kapal-latih')->assertOk()->assertSee($schedule->ship_name);
    }
}
