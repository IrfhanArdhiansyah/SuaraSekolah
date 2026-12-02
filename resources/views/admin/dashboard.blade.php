@extends('layouts.app')

@section('title', 'Panel Admin | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@section('content')
	<main class="admin-main">
		<header class="admin-header">
			<div>
				<span class="student-eyebrow"><x-icon name="gauge-high" /> Panel pengelola</span>
				<h1>Kelola aspirasi siswa</h1>
				<p>Tinjau laporan, perbarui status, dan kirim tanggapan kepada siswa.</p>
			</div>
			<div class="admin-header-actions">
				<span>{{ auth()->user()->name }}</span>
				<a class="button button-secondary" href="{{ route('home') }}">Lihat situs</a>
				<form action="{{ route('logout') }}" method="POST">
					@csrf
					<button class="button button-secondary" type="submit">Keluar</button>
				</form>
			</div>
		</header>

		<x-flash-alert />
		@if ($errors->any())
			<div class="form-error-banner" role="alert">{{ $errors->first() }}</div>
		@endif

		<section class="student-summary-cards admin-summary-cards" aria-label="Ringkasan aspirasi">
			@foreach (['Dikirim' => 'Menunggu', 'Diproses' => 'Diproses', 'Selesai' => 'Selesai'] as $status => $label)
				<article class="summary-stat-card {{ $status === 'Selesai' ? 'is-done' : ($status === 'Diproses' ? 'is-progress' : 'is-sent') }}">
					<strong class="summary-stat-value">{{ $counts->get($status, 0) }}</strong>
					<span class="summary-stat-label">{{ $label }}</span>
				</article>
			@endforeach
		</section>

		<section class="student-panel admin-aspiration-panel" aria-labelledby="admin-aspirations-title">
			<div class="student-panel-head">
				<div>
					<h2 id="admin-aspirations-title">Semua laporan</h2>
					<p>{{ $aspirasis->total() }} aspirasi tercatat</p>
				</div>
			</div>

			<div class="admin-aspiration-list">
				@forelse ($aspirasis as $aspirasi)
					<article class="admin-aspiration-item">
						<div class="admin-aspiration-summary">
							<div>
								<span class="admin-aspiration-category">{{ $aspirasi->kategori?->nama_kategori ?? 'Lainnya' }}</span>
								<h3>{{ $aspirasi->judul }}</h3>
							</div>
							<time datetime="{{ $aspirasi->created_at->toDateString() }}">{{ $aspirasi->created_at->format('d M Y') }}</time>
						</div>
						<p class="admin-aspiration-description">{{ $aspirasi->isi_aspirasi }}</p>
						<div class="admin-aspiration-owner">
							<span>{{ $aspirasi->user?->name ?? 'Pengguna' }}</span>
							<span>{{ $aspirasi->user?->email }}</span>
							<span>{{ $aspirasi->lokasi }}</span>
						</div>
						@if ($aspirasi->foto)
							<a class="admin-aspiration-photo" href="{{ \Illuminate\Support\Facades\Storage::url($aspirasi->foto) }}" target="_blank" rel="noopener">Lihat foto lampiran</a>
						@endif

						<form class="admin-aspiration-update" action="{{ route('admin.aspirasi.update', $aspirasi) }}" method="POST">
							@csrf
							@method('PATCH')
							<div class="admin-form-field">
								<label for="aspirasi-status-{{ $aspirasi->id }}">Status</label>
								<select id="aspirasi-status-{{ $aspirasi->id }}" name="status" required>
									@foreach (['Dikirim', 'Diproses', 'Selesai'] as $status)
										<option value="{{ $status }}" @selected(old('status', $aspirasi->status) === $status)>{{ $status }}</option>
									@endforeach
								</select>
							</div>
							<div class="admin-form-field admin-response-field">
								<label for="aspirasi-response-{{ $aspirasi->id }}">Tanggapan</label>
								<textarea id="aspirasi-response-{{ $aspirasi->id }}" name="tanggapan" rows="2" maxlength="2000" placeholder="Tulis tanggapan untuk siswa">{{ old('tanggapan', $aspirasi->tanggapan) }}</textarea>
							</div>
							<button class="button button-primary" type="submit">Simpan pembaruan</button>
						</form>
					</article>
				@empty
					<div class="student-empty-state">
						<span class="student-empty-icon"><x-icon name="clipboard-question" /></span>
						<h3>Belum ada aspirasi masuk</h3>
						<p>Laporan siswa akan muncul di sini setelah dikirim.</p>
					</div>
				@endforelse
			</div>

			{{ $aspirasis->links() }}
		</section>
	</main>
@endsection
