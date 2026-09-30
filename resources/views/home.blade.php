@extends('layouts.app')

@section('content')
	<main>
		<section class="home-section" id="beranda" aria-labelledby="home-title">
			<div class="home-shell">
				<div class="hero-content">
					<div class="hero-copy">
						<p class="hero-badge">
							<i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
							Platform Aspirasi Sekolah
						</p>

						<h1 id="home-title">
							Suaramu,<br>
							<span>Membangun Sekolah<br class="desktop-break"> Yang Lebih Baik</span>
						</h1>

						<p class="hero-description">
							Sampaikan aspirasi, kritik, saran, atau keluhanmu secara mudah dan cepat.
							Bersama, kita wujudkan sekolah yang lebih baik.
						</p>

						<div class="hero-actions">
							<a class="button button-primary" href="{{ route('home') }}#aspirasi">
								<i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
								Kirim Aspirasi
								<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
							</a>
							<a class="button button-secondary" href="{{ route('home') }}#aspirasi">
								Lihat Aspirasi
								<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
							</a>
						</div>
					</div>

					<div class="hero-artwork">
						<img src="{{ asset('images/home.jpg') }}" alt="Ilustrasi aspirasi dan komunikasi di sekolah">
					</div>
				</div>
			</div>
		</section>

		<section class="about-section" id="tentang">
			<div class="about-shell">
				<div class="about-copy">
					<div class="section-kicker">
						<span class="kicker-icon"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></span>
						Platform Aspirasi Sekolah
					</div>

					<h2>Tentang <span>SuaraSekolah</span></h2>

					<p>
						SuaraSekolah adalah platform digital yang dirancang untuk memudahkan siswa dalam
						menyampaikan aspirasi, kritik, saran, atau keluhan secara cepat, aman, dan transparan.
					</p>

					<a class="button button-secondary about-button" href="#beranda">
						<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
						Kembali ke Beranda
					</a>
				</div>

				<div class="about-visual">
					<img class="about-image" src="{{ asset('images/tentang.jpg') }}" alt="Siswa berdiskusi dan menyampaikan aspirasi di sekolah">
				</div>
			</div>
		</section>

		<section class="how-it-works-section" id="cara-kerja" aria-labelledby="how-it-works-title">
			<div class="how-it-works-shell">
				<div class="how-it-works-heading">
					<div class="section-kicker">
						<span class="kicker-icon"><i class="fa-solid fa-gears" aria-hidden="true"></i></span>
						Cara Kerja
					</div>

					<h2 id="how-it-works-title">Mudah, Cepat, dan <span>Transparan</span></h2>
					<p>Ikuti langkah berikut untuk menyampaikan aspirasi melalui SuaraSekolah.</p>
				</div>

				<div class="steps-grid">
					<article class="step-card">
						<div class="step-card-top">
							<span class="step-number">1</span>
							<span class="step-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
						</div>
						<h3>Login / Register</h3>
						<p>Buat akun atau masuk untuk mengirim aspirasi dan melihat perkembangannya.</p>
					</article>

					<article class="step-card">
						<div class="step-card-top">
							<span class="step-number">2</span>
							<span class="step-icon"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span>
						</div>
						<h3>Kirim Aspirasi</h3>
						<p>Isi formulir, pilih kategori, lalu ceritakan aspirasi dengan jelas.</p>
					</article>

					<article class="step-card">
						<div class="step-card-top">
							<span class="step-number">3</span>
							<span class="step-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
						</div>
						<h3>Pantau Status</h3>
						<p>Cek perkembangan aspirasi melalui halaman status di akunmu.</p>
					</article>

					<article class="step-card">
						<div class="step-card-top">
							<span class="step-number">4</span>
							<span class="step-icon"><i class="fa-regular fa-comments" aria-hidden="true"></i></span>
						</div>
						<h3>Dapatkan Tanggapan</h3>
						<p>Baca tanggapan dari pihak sekolah saat aspirasi diproses.</p>
					</article>
				</div>
			</div>
		</section>

		<section class="aspiration-section" id="aspirasi" aria-labelledby="aspiration-title">
			<div class="aspiration-shell">
				<div class="aspiration-panel">
					<header class="aspiration-panel-heading">
						<div>
							<h2 id="aspiration-title">Aspirasi Terbaru</h2>
							<p>Daftar aspirasi yang sudah dikirim siswa.</p>
						</div>
						<a class="aspiration-all-link" href="#semua-aspirasi">
							Lihat Semua
							<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
						</a>
					</header>

					<div class="aspiration-list" id="semua-aspirasi" aria-label="Daftar aspirasi terbaru">
						<article class="aspiration-row">
							<i class="fa-solid fa-wifi aspiration-row-icon" aria-hidden="true"></i>
							<div class="aspiration-row-copy">
								<h3>Wifi Lemot</h3>
								<span>Teknologi</span>
							</div>
							<span class="aspiration-status status-done">Selesai</span>
							<time datetime="2026-09-20">20 Sep 2026</time>
							<i class="fa-solid fa-chevron-right aspiration-row-arrow" aria-hidden="true"></i>
						</article>

						<article class="aspiration-row">
							<i class="fa-solid fa-lightbulb aspiration-row-icon" aria-hidden="true"></i>
							<div class="aspiration-row-copy">
								<h3>Lampu sering mati di kelas</h3>
								<span>Fasilitas</span>
							</div>
							<span class="aspiration-status status-sent">Dikirim</span>
							<time datetime="2026-09-20">20 Sep 2026</time>
							<i class="fa-solid fa-chevron-right aspiration-row-arrow" aria-hidden="true"></i>
						</article>

						<article class="aspiration-row">
							<i class="fa-solid fa-fan aspiration-row-icon" aria-hidden="true"></i>
							<div class="aspiration-row-copy">
								<h3>Kipas angin tidak berputar</h3>
								<span>Fasilitas</span>
							</div>
							<span class="aspiration-status status-sent">Dikirim</span>
							<time datetime="2026-09-20">20 Sep 2026</time>
							<i class="fa-solid fa-chevron-right aspiration-row-arrow" aria-hidden="true"></i>
						</article>

						<article class="aspiration-row">
							<i class="fa-solid fa-toilet aspiration-row-icon" aria-hidden="true"></i>
							<div class="aspiration-row-copy">
								<h3>Toilet lantai 2 putra mampet</h3>
								<span>Fasilitas</span>
							</div>
							<span class="aspiration-status status-processing">Diproses</span>
							<time datetime="2026-09-20">20 Sep 2026</time>
							<i class="fa-solid fa-chevron-right aspiration-row-arrow" aria-hidden="true"></i>
						</article>
					</div>
				</div>
			</div>
		</section>
	</main>
@endsection
