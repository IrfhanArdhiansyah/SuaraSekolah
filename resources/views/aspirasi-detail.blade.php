@extends('layouts.app')

@section('title', $aspirasi['judul'] . ' | Aspirasi Saya')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="aspirasi" />

		<main class="student-main aspiration-detail-main">
			<a class="aspiration-detail-back" href="{{ route('aspirasi-saya') }}">
				<x-icon name="arrow-left" />
				Kembali ke aspirasi saya
			</a>

			<div class="aspiration-detail-stage">
				<article class="aspiration-detail-card" aria-labelledby="aspiration-detail-title">
					<header class="aspiration-detail-heading">
						<span class="aspiration-detail-icon" aria-hidden="true">
							<x-icon name="{{ $aspirasi['icon'] }}" />
						</span>
						<div class="aspiration-detail-title-copy">
							<h1 id="aspiration-detail-title">{{ $aspirasi['judul'] }}</h1>
							<span>{{ $aspirasi['kategori'] }}</span>
						</div>
						<span class="student-status {{ $aspirasi['status_class'] }}">{{ $aspirasi['status'] }}</span>
					</header>

					<section class="aspiration-detail-description" aria-labelledby="aspiration-description-title">
						<h2 id="aspiration-description-title">Deskripsi aspirasi</h2>
						<p>{{ $aspirasi['deskripsi'] }}</p>
					</section>

					<section class="aspiration-history" aria-labelledby="aspiration-history-title">
						<h2 id="aspiration-history-title">Riwayat &amp; Tanggapan</h2>
						<ol class="aspiration-timeline">
							<li class="is-current">
								<span class="aspiration-timeline-marker" aria-hidden="true"></span>
								<div>
									<strong>Aspirasi dikirim</strong>
									<time datetime="{{ $aspirasi['tanggal'] }}">{{ \Illuminate\Support\Carbon::parse($aspirasi['tanggal'])->format('d M Y') }}</time>
									<p>Aspirasi kamu telah berhasil dikirim.</p>
								</div>
							</li>
							<li class="{{ in_array($aspirasi['status'], ['Diproses', 'Selesai'], true) ? 'is-current' : '' }}">
								<span class="aspiration-timeline-marker" aria-hidden="true"></span>
								<div>
									<strong>Aspirasi diproses</strong>
									@if ($aspirasi['tanggapan'])
										<p>{{ $aspirasi['tanggapan'] }}</p>
									@endif
								</div>
							</li>
							<li class="{{ $aspirasi['status'] === 'Selesai' ? 'is-current' : '' }}">
								<span class="aspiration-timeline-marker" aria-hidden="true"></span>
								<div><strong>Selesai</strong></div>
							</li>
						</ol>
					</section>

					<footer class="aspiration-detail-actions">
						<button class="aspiration-edit-button" type="button">
							<x-icon name="pen" />
							Edit
						</button>
						<button class="aspiration-delete-button" type="button">
							<x-icon name="trash-can" />
							Hapus
						</button>
					</footer>
				</article>
			</div>
		</main>
	</div>
@endsection
