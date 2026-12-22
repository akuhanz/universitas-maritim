<footer class="bg-primary text-on-primary">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-xl py-12 lg:py-section">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="sm:col-span-2 lg:col-span-4 flex flex-col gap-gutter-md">
                <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-md w-fit">
                    <div class="w-10 h-10 rounded-default bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-sm text-accent" aria-hidden="true">anchor</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-title text-title-md text-on-primary">Universitas Maritim</span>
                        <span class="font-label text-label-md text-accent">Samudra Khatulistiwa</span>
                    </div>
                </a>
                <p class="font-body text-body-md text-primary-container text-pretty">
                    Jl. Pelabuhan Nusantara No. 88, Kawasan Pendidikan Maritim, Pontianak 78117, Kalimantan Barat.
                </p>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-accent">Akademik</h3>
                <ul class="flex flex-col gap-gutter-sm">
                    <li><a href="{{ route('beranda') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Beranda</a></li>
                    <li><a href="{{ route('program-studi.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Program Studi</a></li>
                    <li><a href="{{ route('fasilitas.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Fasilitas Kampus</a></li>
                    <li><a href="{{ route('berita.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Berita Kampus</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-accent">Diklat &amp; Armada</h3>
                <ul class="flex flex-col gap-gutter-sm">
                    <li><a href="{{ route('pelatihan-bahari.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Pelatihan Bahari</a></li>
                    <li><a href="{{ route('jadwal-kapal.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Jadwal Kapal Latih</a></li>
                    <li><a href="{{ route('pengumuman.index') }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('pelatihan-bahari.index', ['kategori' => 'Keselamatan Laut']) }}" class="font-body text-body-md text-primary-container hover:text-on-primary transition-colors">Sertifikasi STCW</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-accent">Layanan Informasi</h3>
                <ul class="flex flex-col gap-gutter-sm">
                    <li class="flex items-center gap-gutter-sm min-w-0">
                        <span class="material-symbols-outlined text-title-md text-accent shrink-0" aria-hidden="true">mail</span>
                        <span class="font-body text-body-md text-primary-container break-all">humas@umsk.ac.id</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-accent shrink-0" aria-hidden="true">call</span>
                        <span class="font-body text-body-md text-primary-container tabular-nums">(0561) 742-890</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-accent shrink-0" aria-hidden="true">schedule</span>
                        <span class="font-body text-body-md text-primary-container">Senin–Jumat, 08.00–16.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-gutter-xl pt-gutter-lg border-t border-primary-container/20 flex flex-col sm:flex-row sm:flex-wrap sm:items-center justify-between gap-gutter-sm sm:gap-gutter-md">
            <p class="font-body text-body-md text-primary-container">
                © 2026 Universitas Maritim Samudra Khatulistiwa. Seluruh hak cipta dilindungi.
            </p>
            <p class="font-label text-label-md text-accent">
                Menjaga Samudra, Membangun Bangsa
            </p>
        </div>
    </div>
</footer>
