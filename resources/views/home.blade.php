@extends('layouts.app')

@section('title', 'SuaraSekolah - Platform Aspirasi Digital Siswa')

@section('content')
    <main>
        {{-- Hero Section --}}
        <section class="home-section" id="beranda" aria-labelledby="home-title">
            <div class="home-shell">
                <div class="hero-content">
                    <div class="hero-copy reveal-up">
                        <div class="hero-badge-wrap">
                            <span class="hero-badge">
                                <x-icon name="sparkles" style="font-size: 16px" aria-hidden="true" />
                                <span>Platform Resmi Aspirasi Siswa</span>
                            </span>
                        </div>

                        <h1 id="home-title">
                            Suaramu,<br>
                            <span>Membangun Sekolah<br class="desktop-break"> Lebih Maju &amp; Nyaman</span>
                        </h1>

                        <p class="hero-description">
                            Sampaikan aspirasi, ide inovatif, kritik membangun, atau keluhan fasilitas secara mudah, aman, dan transparan. Bersama, kita wujudkan lingkungan belajar yang unggul.
                        </p>

                        <div class="hero-actions">
                            @auth
                                <a class="button button-primary" href="{{ route('kirim-aspirasi') }}">
                                    <x-icon name="paper-plane" aria-hidden="true" />
                                    Kirim Aspirasi
                                    <x-icon name="arrow-right" aria-hidden="true" />
                                </a>
                            @else
                                <a class="button button-primary" href="{{ route('login') }}">
                                    <x-icon name="paper-plane" aria-hidden="true" />
                                    Kirim Aspirasi Sekarang
                                    <x-icon name="arrow-right" aria-hidden="true" />
                                </a>
                            @endauth
                            <a class="button button-secondary" href="#aspirasi">
                                <x-icon name="list-check" aria-hidden="true" />
                                Lihat Aspirasi Publik
                            </a>
                        </div>

                        <div class="hero-trust-bar">
                            <div class="trust-item">
                                <x-icon name="shield-halved" aria-hidden="true" />
                                <span>100% Aman &amp; Terlindungi</span>
                            </div>
                            <div class="trust-item">
                                <x-icon name="bolt" aria-hidden="true" />
                                <span>Respon Cepat Sekolah</span>
                            </div>
                            <div class="trust-item">
                                <x-icon name="chart-line" aria-hidden="true" />
                                <span>Pantau Progres Realtime</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-artwork-wrapper reveal-fade" data-delay="150">
                        <div class="hero-artwork-decor-blob"></div>
                        <div class="hero-artwork">
                            <img src="{{ asset('images/home.jpg') }}" alt="Siswa SMK Wikrama belajar praktik bersama di laboratorium komputer">

                            {{-- Floating Badges over Realistic Photo --}}
                            <div class="floating-stat floating-stat-top">
                                <div class="floating-stat-icon stat-icon-green">
                                    <x-icon name="bolt" aria-hidden="true" />
                                </div>
                                <div class="floating-stat-content">
                                    <strong>Pantau perkembangan</strong>
                                    <span>Status diperbarui oleh pihak sekolah</span>
                                </div>
                            </div>

                            <div class="floating-stat floating-stat-bottom">
                                <div class="floating-stat-icon stat-icon-blue">
                                    <x-icon name="circle-check" aria-hidden="true" />
                                </div>
                                <div class="floating-stat-content">
                                    <strong>{{ $homeStats['completionRate'] }}% Aspirasi Selesai</strong>
                                    <span>Ditindaklanjuti tuntas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Statistics Bar --}}
        <section class="stats-bar-section" aria-label="Statistik platform SuaraSekolah">
            <div class="home-shell">
                <div class="stats-grid reveal-up">
                    <div class="stat-card">
                        <div class="stat-icon-wrap bg-blue-soft">
                            <x-icon name="comments" aria-hidden="true" />
                        </div>
                        <div class="stat-meta">
                            <span class="stat-number">{{ number_format($homeStats['total'], 0, ',', '.') }}</span>
                            <span class="stat-label">Aspirasi Terkumpul</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon-wrap bg-green-soft">
                            <x-icon name="check-double" aria-hidden="true" />
                        </div>
                        <div class="stat-meta">
                            <span class="stat-number">{{ $homeStats['completionRate'] }}%</span>
                            <span class="stat-label">Terselesaikan Tuntas</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon-wrap bg-amber-soft">
                            <x-icon name="history" aria-hidden="true" />
                        </div>
                        <div class="stat-meta">
                            <span class="stat-number">{{ number_format($homeStats['inProgress'], 0, ',', '.') }}</span>
                            <span class="stat-label">Sedang Ditangani</span>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon-wrap bg-purple-soft">
                            <x-icon name="users" aria-hidden="true" />
                        </div>
                        <div class="stat-meta">
                            <span class="stat-number">{{ number_format($homeStats['students'], 0, ',', '.') }}</span>
                            <span class="stat-label">Akun Siswa</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tentang Section --}}
        <section class="about-section" id="tentang" aria-labelledby="about-title">
            <div class="about-shell">
                <div class="about-visual-wrapper reveal-left">
                    <div class="about-visual-blob"></div>
                    <div class="about-visual">
                        <img class="about-image" src="{{ asset('images/tentang.jpg') }}" alt="Gedung utama SMK Wikrama Kota Bogor">
                        <div class="about-float-stat">
                            <strong>{{ $homeStats['completionRate'] }}%</strong>
                            <span>Tuntas ditangani</span>
                        </div>
                        <div class="about-badge-card">
                            <div class="about-badge-icon">
                                <x-icon name="handshake-angle" aria-hidden="true" />
                            </div>
                            <div class="about-badge-text">
                                <strong>Kolaborasi Bermakna</strong>
                                <span>Menjembatani aspirasi siswa &amp; respon nyata pihak sekolah</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="about-copy reveal-right">
                    <div class="section-kicker">
                        <x-icon name="megaphone" style="font-size: 16px" aria-hidden="true" />
                        <span>Tentang Kami</span>
                    </div>

                    <h2 id="about-title">Menghubungkan Suara Siswa dengan <span>Tindakan Nyata Sekolah</span></h2>

                    <p class="about-lead">
                        <strong>SuaraSekolah</strong> hadir sebagai wadah digital modern yang dirancang untuk memastikan setiap ide, keluhan fasilitas, dan kritik konstruktif siswa tersampaikan langsung ke pihak sekolah tanpa hambatan.
                    </p>

                    <div class="about-features-list">
                        <div class="about-feature-item">
                            <div class="feature-icon-box">
                                <x-icon name="shield-halved" aria-hidden="true" />
                            </div>
                            <div>
                                <h3>Aman &amp; Terlindungi</h3>
                                <p>Siswa dapat menyampaikan laporan dengan nyaman tanpa rasa khawatir.</p>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <div class="feature-icon-box">
                                <x-icon name="bolt-lightning" aria-hidden="true" />
                            </div>
                            <div>
                                <h3>Alur Langsung ke Tim Terkait</h3>
                                <p>Laporan langsung masuk ke dashboard staf Sarpras, Kurikulum, atau BK sekolah.</p>
                            </div>
                        </div>

                        <div class="about-feature-item">
                            <div class="feature-icon-box">
                                <x-icon name="chart-pie" aria-hidden="true" />
                            </div>
                            <div>
                                <h3>Status Transparan</h3>
                                <p>Pantau tahapan penanganan secara terbuka dari status 'Dikirim', 'Diproses', hingga 'Selesai'.</p>
                            </div>
                        </div>
                    </div>

                    <div class="about-cta-row">
                        <a class="button button-primary" href="#aspirasi">
                            Jelajahi Aspirasi
                            <x-icon name="arrow-right" aria-hidden="true" />
                        </a>
                        <a class="button button-secondary" href="#beranda">
                            <x-icon name="arrow-up" aria-hidden="true" />
                            Kembali ke Atas
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Kategori Section --}}
        <section class="categories-section" id="kategori" aria-labelledby="categories-title">
            <div class="home-shell">
                <div class="section-header-center reveal-up">
                    <div class="section-kicker">
                        <span class="kicker-icon"><x-icon name="layer-group" aria-hidden="true" /></span>
                        Kategori Layanan
                    </div>
                    <h2 id="categories-title">Apa Saja yang Bisa Kamu <span>Aspirasikan?</span></h2>
                    <p>Pilih kategori yang sesuai agar laporanmu segera diterima oleh divisi sekolah yang tepat.</p>
                </div>

                <div class="categories-grid reveal-up">
                    <article class="category-card">
                        <div class="category-icon-box bg-blue">
                            <x-icon name="screwdriver-wrench" aria-hidden="true" />
                        </div>
                        <h3>Fasilitas &amp; Sarana</h3>
                        <p>Kondisi meja, kursi kelas, pendingin AC, proyektor, kipas angin, dan peralatan ruang belajar.</p>
                        <span class="category-tag">Sarana Prasarana</span>
                    </article>

                    <article class="category-card">
                        <div class="category-icon-box bg-cyan">
                            <x-icon name="wifi" aria-hidden="true" />
                        </div>
                        <h3>Teknologi &amp; Jaringan</h3>
                        <p>Koneksi Wi-Fi sekolah, komputer laboratorium, portal belajar digital, audio kelas, dan printer.</p>
                        <span class="category-tag">Divisi IT</span>
                    </article>

                    <article class="category-card">
                        <div class="category-icon-box bg-green">
                            <x-icon name="broom" aria-hidden="true" />
                        </div>
                        <h3>Kebersihan Lingkungan</h3>
                        <p>Kebersihan toilet, ketersediaan tempat sampah pilah, sanitasi kantin, dan keasrian taman sekolah.</p>
                        <span class="category-tag">Lingkungan Hidup</span>
                    </article>

                    <article class="category-card">
                        <div class="category-icon-box bg-amber">
                            <x-icon name="book-open-reader" aria-hidden="true" />
                        </div>
                        <h3>Pembelajaran &amp; Kelas</h3>
                        <p>Buku perpustakaan, kenyamanan ruang baca, jadwal pelajaran, materi praktikum laboratorium.</p>
                        <span class="category-tag">Kurikulum</span>
                    </article>

                    <article class="category-card">
                        <div class="category-icon-box bg-purple">
                            <x-icon name="trophy" aria-hidden="true" />
                        </div>
                        <h3>Kegiatan &amp; Ekstrakurikuler</h3>
                        <p>Dukungan perlengkapan olahraga, kegiatan organisasi OSIS/MPK, wadah lomba dan minat bakat.</p>
                        <span class="category-tag">Kesiswaan</span>
                    </article>

                    <article class="category-card">
                        <div class="category-icon-box bg-rose">
                            <x-icon name="lightbulb" aria-hidden="true" />
                        </div>
                        <h3>Saran &amp; Inovasi Baru</h3>
                        <p>Punya ide kreatif untuk program sekolah, event tahunan, atau sistem baru? Suarakan di sini!</p>
                        <span class="category-tag">Inovasi Siswa</span>
                    </article>
                </div>
            </div>
        </section>

        {{-- Cara Kerja Section --}}
        <section class="how-it-works-section" id="cara-kerja" aria-labelledby="how-it-works-title">
            <div class="how-it-works-shell">
                <div class="how-it-works-heading reveal-up">
                    <div class="section-kicker">
                        <span class="kicker-icon"><x-icon name="gears" aria-hidden="true" /></span>
                        Alur Sederhana
                    </div>

                    <h2 id="how-it-works-title">Mudah, Cepat, dan <span>100% Transparan</span></h2>
                    <p>Hanya dengan 4 langkah mudah, suaramu sudah sampai ke pihak penanggung jawab sekolah.</p>
                </div>

                <div class="steps-grid reveal-up">
                    <article class="step-card">
                        <div class="step-card-top">
                            <span class="step-number">01</span>
                            <span class="step-icon"><x-icon name="user-plus" aria-hidden="true" /></span>
                        </div>
                        <h3>Masuk / Daftar Akun</h3>
                        <p>Gunakan akun siswa untuk mengirim aspirasi dan memantau status secara privat.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-card-top">
                            <span class="step-number">02</span>
                            <span class="step-icon"><x-icon name="pen-to-square" aria-hidden="true" /></span>
                        </div>
                        <h3>Tulis Aspirasimu</h3>
                        <p>Pilih kategori yang relevan, sertakan detail lokasi, dan ceritakan masalah dengan jelas.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-card-top">
                            <span class="step-number">03</span>
                            <span class="step-icon"><x-icon name="clock-rotate-left" aria-hidden="true" /></span>
                        </div>
                        <h3>Verifikasi &amp; Tindak Lanjut</h3>
                        <p>Pihak sekolah menerima laporan dan menugaskan tim untuk langsung memeriksa ke lapangan.</p>
                    </article>

                    <article class="step-card">
                        <div class="step-card-top">
                            <span class="step-number">04</span>
                            <span class="step-icon"><x-icon name="circle-check" aria-hidden="true" /></span>
                        </div>
                        <h3>Solusi Terwujud</h3>
                        <p>Perbaikan selesai! Dapatkan notifikasi dan tanggapan resmi langsung di akunmu.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- Aspirasi Section --}}
        <section class="aspiration-section" id="aspirasi" aria-labelledby="aspiration-title">
            <div class="aspiration-shell">
                <div class="aspiration-panel reveal-up">
                    <header class="aspiration-panel-heading">
                        <div>
                            <span class="aspiration-eyebrow"><x-icon name="users" aria-hidden="true" /> Aspirasi Terbuka</span>
                            <h2 id="aspiration-title">Aspirasi Terbaru Siswa</h2>
                            <p>Pantau aspirasi terbuka, perkembangan, dan transparansi penyelesaiannya di sekolah kita.</p>
                        </div>
                        <div class="aspiration-filter-chips" role="group" aria-label="Filter kategori aspirasi">
                            <button class="chip-filter active" type="button" data-filter="all" aria-pressed="true"><x-icon name="list" aria-hidden="true" /> Semua</button>
                            <button class="chip-filter" type="button" data-filter="Teknologi" aria-pressed="false"><x-icon name="wifi" aria-hidden="true" /> Teknologi</button>
                            <button class="chip-filter" type="button" data-filter="Fasilitas" aria-pressed="false"><x-icon name="tools" aria-hidden="true" /> Fasilitas</button>
                            <button class="chip-filter" type="button" data-filter="Kebersihan" aria-pressed="false">Kebersihan</button>
                        </div>
                    </header>

                    <div class="aspiration-list" id="semua-aspirasi" aria-label="Daftar aspirasi terbaru">
                        @forelse ($publicAspirasis as $aspirasi)
                            @php
                                $categoryName = $aspirasi->kategori?->nama_kategori ?? 'Lainnya';
                                $filterCategory = match (true) {
                                    str_contains($categoryName, 'Teknologi') => 'Teknologi',
                                    str_contains($categoryName, 'Fasilitas') => 'Fasilitas',
                                    str_contains($categoryName, 'Kebersihan') => 'Kebersihan',
                                    default => 'Lainnya',
                                };
                                $statusMeta = match ($aspirasi->status) {
                                    'Selesai' => ['class' => 'status-done', 'icon' => 'circle-check'],
                                    'Diproses' => ['class' => 'status-processing', 'icon' => 'spinner'],
                                    default => ['class' => 'status-sent', 'icon' => 'paper-plane'],
                                };
                                $iconTone = match ($filterCategory) {
                                    'Teknologi' => 'aspiration-icon-technology',
                                    'Kebersihan' => 'aspiration-icon-cleanliness',
                                    default => 'aspiration-icon-fan',
                                };
                            @endphp
                            <article class="aspiration-row" data-category="{{ $filterCategory }}">
                                <div class="aspiration-row-icon-wrap {{ $iconTone }}">
                                    <x-icon name="{{ \App\Models\Kategori::iconForLabel($categoryName) }}" class="aspiration-row-icon" />
                                </div>
                                <div class="aspiration-row-copy">
                                    <h3>{{ $aspirasi->judul }}</h3>
                                    <div class="aspiration-meta-tags">
                                        <span class="meta-category"><x-icon name="tag" /> {{ $categoryName }}</span>
                                        <span class="meta-location"><x-icon name="map-pin" /> {{ $aspirasi->lokasi }}</span>
                                    </div>
                                </div>
                                <span class="aspiration-status {{ $statusMeta['class'] }}">
                                    <x-icon name="{{ $statusMeta['icon'] }}" class="{{ $aspirasi->status === 'Diproses' ? 'is-spinning' : '' }}" />
                                    {{ $aspirasi->status }}
                                </span>
                                <time datetime="{{ $aspirasi->created_at->toDateString() }}">{{ $aspirasi->created_at->format('d M Y') }}</time>
                                <x-icon name="chevron-right" class="aspiration-row-arrow" aria-hidden="true" />
                            </article>
                        @empty
                            <div class="home-aspiration-empty">
                                <strong>Belum ada aspirasi yang dibagikan.</strong>
                                <span>Laporan terbaru akan tampil di sini setelah dikirim.</span>
                            </div>
                        @endforelse
                    </div>

                    <div class="aspiration-panel-footer">
                        <p class="aspiration-footer-note">
                            <x-icon name="circle-info" aria-hidden="true" /> Seluruh data pelaporan diarsipkan dengan rapi untuk menjamin keterbukaan penanganan sekolah.
                        </p>
                        @auth
                            <a class="button button-primary" href="{{ route('kirim-aspirasi') }}">
                                <x-icon name="paper-plane" aria-hidden="true" />
                                Buat Aspirasi Baru
                            </a>
                        @else
                            <a class="button button-primary" href="{{ route('login') }}">
                                <x-icon name="paper-plane" aria-hidden="true" />
                                Sampaikan Aspirasimu
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        {{-- Testimoni Siswa Section --}}
        <section class="testimonials-section" aria-labelledby="testimonial-title">
            <div class="home-shell">
                <div class="section-header-center reveal-up">
                    <div class="section-kicker">
                        <span class="kicker-icon"><x-icon name="heart" aria-hidden="true" /></span>
                        Dampak Positif
                    </div>
                    <h2 id="testimonial-title">Bukti Nyata Bahwa <span>Suaramu Didengar</span></h2>
                    <p>Cerita perubahan nyata dari siswa setelah menyampaikan aspirasi melalui SuaraSekolah.</p>
                </div>

                <div class="testimonials-grid reveal-up">
                    <article class="testimonial-card">
                        <div class="testimonial-stars">
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                        </div>
                        <p class="testimonial-quote">
                            "Wi-Fi di Lab Komputer yang tadinya sering lemot langsung ditangani teknisi dalam 2 hari setelah laporan dikirim. Praktik coding sekarang jadi lancar banget tanpa buffering!"
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar-badge bg-blue">RF</div>
                            <div class="author-meta">
                                <strong>Rian Firmansyah</strong>
                                <span>Siswa Kelas XI RPL 1</span>
                            </div>
                        </div>
                    </article>

                    <article class="testimonial-card">
                        <div class="testimonial-stars">
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                        </div>
                        <p class="testimonial-quote">
                            "Lampu kelas kami yang sering padam tiba-tiba sangat mengganggu saat belajar. Lewat web ini kami lapor sore, besok siangnya teknisi Sarpras langsung mengganti lampu baru."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar-badge bg-purple">NS</div>
                            <div class="author-meta">
                                <strong>Nabila Syahrani</strong>
                                <span>Siswi Kelas XII MIPA 2</span>
                            </div>
                        </div>
                    </article>

                    <article class="testimonial-card">
                        <div class="testimonial-stars">
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                            <x-icon name="star" aria-hidden="true" />
                        </div>
                        <p class="testimonial-quote">
                            "Kantin sekolah sekarang jauh lebih tertib dan tempat sampah terpilah diperbanyak. SuaraSekolah benar-benar menjembatani kebutuhan siswa dengan pihak manajemen sekolah."
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar-badge bg-green">DA</div>
                            <div class="author-meta">
                                <strong>Dimas Aryanto</strong>
                                <span>Perwakilan Pengurus OSIS</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- FAQ Section --}}
        <section class="faq-section" id="faq" aria-labelledby="faq-title">
            <div class="home-shell">
                <div class="section-header-center reveal-up">
                    <div class="section-kicker">
                        <span class="kicker-icon"><x-icon name="circle-question" aria-hidden="true" /></span>
                        Pertanyaan Populer
                    </div>
                    <h2 id="faq-title">Punya Pertanyaan? <span>Kami Punya Jawabannya</span></h2>
                    <p>Temukan jawaban seputar keamanan, alur pelaporan, dan penanganan aspirasi sekolah.</p>
                </div>

                <div class="faq-accordion-wrap reveal-up">
                    <details class="faq-item" open>
                        <summary class="faq-summary">
                            <span>Apakah identitas saya aman saat menyampaikan aspirasi?</span>
                            <x-icon name="chevron-down" class="faq-chevron" aria-hidden="true" />
                        </summary>
                        <div class="faq-content">
                            <p>Tentu saja. SuaraSekolah menerapkan protokol perlindungan data siswa. Setiap laporan ditinjau secara objektif dan profesional tanpa memengaruhi nilai akademik maupun hubungan siswa di sekolah.</p>
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary class="faq-summary">
                            <span>Berapa lama waktu penanganan aspirasi yang saya kirimkan?</span>
                            <x-icon name="chevron-down" class="faq-chevron" aria-hidden="true" />
                        </summary>
                        <div class="faq-content">
                            <p>Rata-rata verifikasi awal dilakukan dalam waktu kurang dari 24 jam kerja. Untuk perbaikan fasilitas fisik (seperti AC, lampu, kran air), estimasi pengerjaan berkisar antara 1 hingga 3 hari kerja tergantung ketersediaan suku cadang.</p>
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary class="faq-summary">
                            <span>Siapa saja yang membaca dan menindaklanjuti aspirasi saya?</span>
                            <x-icon name="chevron-down" class="faq-chevron" aria-hidden="true" />
                        </summary>
                        <div class="faq-content">
                            <p>Aspirasi diteruskan secara otomatis sesuai kategori: bagian Sarana Prasarana (fasilitas), bagian IT (jaringan), bagian Kesiswaan/BK (pembinaan dan kenyamanan), atau Kepala Sekolah untuk kebijakan umum.</p>
                        </div>
                    </details>

                    <details class="faq-item">
                        <summary class="faq-summary">
                            <span>Bagaimana cara mengetahui bahwa aspirasi saya sedang dikerjakan?</span>
                            <x-icon name="chevron-down" class="faq-chevron" aria-hidden="true" />
                        </summary>
                        <div class="faq-content">
                            <p>Kamu dapat memantau status secara langsung di menu "Aspirasi Saya" di dashboard siswa. Setiap ada perubahan status (Dikirim &rarr; Diproses &rarr; Selesai), kamu juga akan menerima notifikasi lengkap dengan catatan tanggapan dari tim sekolah.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>

        {{-- CTA Section --}}
        <section class="cta-banner-section" aria-label="Ajak kirim aspirasi">
            <div class="home-shell">
                <div class="cta-banner-card reveal-up">
                    <div class="cta-banner-content">
                        <span class="cta-badge"><x-icon name="rocket" style="font-size: 16px" aria-hidden="true" /> <span>Mari Berkontribusi Nyata</span></span>
                        <h2>Punya Ide atau Masukan untuk Sekolah Tercinta?</h2>
                        <p>Jangan pendam suaramu! Setiap kritik membangun dan aspirasi cerdasmu adalah langkah awal kemajuan sekolah kita bersama.</p>
                        <div class="cta-buttons">
                            @auth
                                <a class="button button-white" href="{{ route('kirim-aspirasi') }}">
                                    <x-icon name="paper-plane" aria-hidden="true" />
                                    Kirim Aspirasi Sekarang
                                </a>
                                <a class="button button-outline-white" href="{{ route('dashboard') }}">
                                    Buka Dashboard Saya
                                </a>
                            @else
                                <a class="button button-white" href="{{ route('register') }}">
                                    <x-icon name="user-plus" aria-hidden="true" />
                                    Daftar Akun Siswa
                                </a>
                                <a class="button button-outline-white" href="{{ route('login') }}">
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Live category filter with smooth row transition
        const filterButtons = document.querySelectorAll('.chip-filter');
        const rows = document.querySelectorAll('.aspiration-row');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-pressed', 'false');
                });
                button.classList.add('active');
                button.setAttribute('aria-pressed', 'true');

                const selectedCategory = button.getAttribute('data-filter');
                let visibleIndex = 0;

                rows.forEach(row => {
                    const rowCategory = row.getAttribute('data-category');
                    const matches = selectedCategory === 'all' || rowCategory === selectedCategory;

                    row.classList.remove('is-filtering-in');
                    if (matches) {
                        row.style.display = 'grid';
                        if (!prefersReduced) {
                            row.style.animationDelay = `${Math.min(visibleIndex * 35, 180)}ms`;
                            void row.offsetWidth;
                            row.classList.add('is-filtering-in');
                        }
                        visibleIndex += 1;
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });

        // One-shot stat counter animation when stats section enters viewport
        const statNumbers = document.querySelectorAll('.stat-number');
        if (statNumbers.length && !prefersReduced && 'IntersectionObserver' in window) {
            const parseStat = (raw) => {
                const text = raw.trim();
                const match = text.match(/^([^\d]*)([\d.,]+)(.*)$/);
                if (!match) return null;
                const prefix = match[1];
                const numStr = match[2];
                const suffix = match[3];
                const hasThousandDot = /^\d{1,3}(\.\d{3})+$/.test(numStr);
                const target = hasThousandDot
                    ? parseFloat(numStr.replace(/\./g, ''))
                    : parseFloat(numStr.replace(',', '.'));
                const decimals = !hasThousandDot && numStr.includes('.') ? numStr.split('.')[1].length : 0;
                return { prefix, target, decimals, hasThousandDot, suffix };
            };

            const formatStat = (val, meta) => {
                if (meta.hasThousandDot) {
                    return `${meta.prefix}${Math.round(val).toLocaleString('id-ID')}${meta.suffix}`;
                }
                return `${meta.prefix}${val.toFixed(meta.decimals)}${meta.suffix}`;
            };

            const statsObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const meta = parseStat(el.textContent);
                    statsObserver.unobserve(el);
                    if (!meta || Number.isNaN(meta.target)) return;

                    const duration = 700;
                    const start = performance.now();
                    const tick = (now) => {
                        const t = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - t, 3);
                        el.textContent = formatStat(meta.target * eased, meta);
                        if (t < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.4 });

            statNumbers.forEach((el) => statsObserver.observe(el));
        }
    });
</script>
@endpush
