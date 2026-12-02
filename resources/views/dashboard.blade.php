@extends('layouts.app')

@section('title', 'Dashboard Siswa | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@php
	$counts = [
		'Selesai' => $counts->get('Selesai', 0),
		'Diproses' => $counts->get('Diproses', 0),
		'Dikirim' => $counts->get('Dikirim', 0),
	];
	$statusMap = [
		'Selesai' => ['seg' => 'seg-done', 'icon' => 'circle-check', 'bg' => 'bg-green-soft', 'class' => 'status-complete'],
		'Diproses' => ['seg' => 'seg-process', 'icon' => 'spinner', 'bg' => 'bg-amber-soft', 'class' => 'status-progress'],
		'Dikirim' => ['seg' => 'seg-sent', 'icon' => 'paper-plane', 'bg' => 'bg-blue-soft', 'class' => 'status-sent'],
	];
	$studentName = auth()->user()?->name ?? 'Siswa';
@endphp

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="dashboard" />

		<main class="student-main">
			<x-student-topbar
				eyebrow="Portal siswa"
				eyebrow-icon="gauge-high"
				:title="'Selamat datang, ' . $studentName"
				subtitle="Pantau status aspirasi dan tindak lanjut dari pihak sekolah."
			>
				<a class="button button-primary student-topbar-cta" href="{{ route('kirim-aspirasi') }}">
					<x-icon name="plus" />
					<span>Kirim aspirasi</span>
				</a>
			</x-student-topbar>

			<x-flash-alert />

			<section class="student-summary-cards" aria-label="Ringkasan status aspirasi">
				<article class="summary-stat-card is-sent">
					<span class="summary-stat-icon">
						<x-icon name="paper-plane" />
					</span>
					<strong class="summary-stat-value">{{ $counts['Dikirim'] }}</strong>
					<span class="summary-stat-label">Aspirasi Dikirim</span>
				</article>

				<article class="summary-stat-card is-progress">
					<span class="summary-stat-icon">
						<x-icon name="clock" />
					</span>
					<strong class="summary-stat-value">{{ $counts['Diproses'] }}</strong>
					<span class="summary-stat-label">Sedang Diproses</span>
				</article>

				<article class="summary-stat-card is-total">
					<span class="summary-stat-icon">
						<x-icon name="stack-2" />
					</span>
					<strong class="summary-stat-value">{{ $total }}</strong>
					<span class="summary-stat-label">Total Aspirasi</span>
				</article>

				<article class="summary-stat-card is-done">
					<span class="summary-stat-icon">
						<x-icon name="circle-check" />
					</span>
					<strong class="summary-stat-value">{{ $counts['Selesai'] }}</strong>
					<span class="summary-stat-label">Aspirasi Selesai</span>
				</article>
			</section>

			<div class="student-dashboard-grid">
				<section class="student-panel" aria-labelledby="recent-title">
					<div class="student-panel-head">
						<div>
							<h2 id="recent-title">Aspirasi terbaru</h2>
							<p>Aspirasi yang terakhir kamu sampaikan.</p>
						</div>
						<a class="student-link" href="{{ route('aspirasi-saya') }}">
							<span>Buka semua</span>
							<x-icon name="arrow-right" />
						</a>
					</div>

					<div class="student-aspiration-list">
						@forelse ($recent as $aspirasi)
							@php($meta = $statusMap[$aspirasi->status] ?? $statusMap['Dikirim'])
							<a class="student-aspiration-row" href="{{ route('aspirasi-saya') }}">
								<span class="student-aspiration-icon {{ $meta['bg'] }}">
									<x-icon name="{{ \App\Models\Kategori::iconForLabel($aspirasi->kategori?->nama_kategori ?? 'Lainnya') }}" />
								</span>
								<div class="student-aspiration-copy">
									<strong>{{ $aspirasi->judul }}</strong>
									<small><x-icon name="tag" /> {{ $aspirasi->kategori?->nama_kategori ?? 'Lainnya' }}</small>
								</div>
								<span class="student-status {{ $meta['class'] }}">
									<x-icon name="{{ $meta['icon'] }}" class="{{ $aspirasi->status === 'Diproses' ? 'is-spinning' : '' }}" />
									{{ $aspirasi->status }}
								</span>
								<time datetime="{{ $aspirasi->tanggal->toDateString() }}">{{ $aspirasi->tanggal->format('d M Y') }}</time>
								<x-icon name="chevron-right" class="student-row-arrow" />
							</a>
						@empty
							<div class="student-empty-state">
								<span class="student-empty-icon"><x-icon name="clipboard-question" /></span>
								<h3>Belum ada aspirasi</h3>
								<p>Aspirasi yang kamu kirim akan muncul di sini.</p>
								<a class="button button-primary" href="{{ route('kirim-aspirasi') }}">Kirim aspirasi pertama</a>
							</div>
						@endforelse
					</div>
				</section>

				<aside class="student-dashboard-aside">
					<section class="student-cta-card">
						<span class="student-cta-icon"><x-icon name="bulb" /></span>
						<h2>Ada fasilitas rusak atau ide baru?</h2>
						<p>Laporkan langsung ke pihak sekolah. Setiap aspirasi ditinjau dalam waktu kurang dari 24 jam kerja.</p>
						<a class="button button-light" href="{{ route('kirim-aspirasi') }}">
							<x-icon name="paper-plane" />
							<span>Kirim aspirasi</span>
						</a>
					</section>

					<section class="student-note-card" aria-labelledby="status-guide-title">
						<h2 id="status-guide-title">Arti status aspirasi</h2>
						<ul class="student-note-list">
							<li>
								<span class="legend-dot seg-sent"></span>
								<div>
									<strong>Dikirim</strong>
									<p>Aspirasi masuk antrean dan menunggu verifikasi.</p>
								</div>
							</li>
							<li>
								<span class="legend-dot seg-process"></span>
								<div>
									<strong>Diproses</strong>
									<p>Laporan sedang ditangani oleh tim terkait.</p>
								</div>
							</li>
							<li>
								<span class="legend-dot seg-done"></span>
								<div>
									<strong>Selesai</strong>
									<p>Tindak lanjut sudah dilakukan dan laporan ditutup.</p>
								</div>
							</li>
						</ul>
					</section>
				</aside>
			</div>
		</main>
	</div>
@endsection
