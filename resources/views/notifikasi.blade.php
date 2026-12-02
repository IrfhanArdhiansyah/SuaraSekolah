@extends('layouts.app')

@section('title', 'Notifikasi | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="notifikasi" />

		<main class="student-main">
			<x-flash-alert />

			<x-student-topbar
				eyebrow="Pusat notifikasi"
				eyebrow-icon="bell"
				title="Notifikasi dan pembaruan"
				subtitle="Pantau respon resmi, jadwal perbaikan, dan pengumuman sekolah."
			>
				@if ($unreadCount > 0)
					<form action="{{ route('notifikasi.read-all') }}" method="POST">
						@csrf
						<button class="button button-secondary student-topbar-cta" type="submit">
							<x-icon name="check-double" />
							<span>Tandai sudah dibaca</span>
						</button>
					</form>
				@endif
			</x-student-topbar>

			<section class="student-panel" id="daftar-notifikasi" aria-labelledby="notifications-title">
				<div class="student-panel-head">
					<div>
						<h2 id="notifications-title">Semua notifikasi</h2>
						<p>Pemberitahuan terkini seputar aspirasi yang kamu ajukan.</p>
					</div>
					<span class="student-count">{{ $unreadCount }} belum dibaca</span>
				</div>

				<div class="notification-list">
					@forelse ($notifications as $notification)
						@php
							$meta = match ($notification->aspirasi?->status) {
								'Selesai' => ['class' => 'type-success', 'icon' => 'circle-check', 'label' => 'Selesai', 'bg' => 'bg-green-soft'],
								'Diproses' => ['class' => 'type-warning', 'icon' => 'history', 'label' => 'Diproses', 'bg' => 'bg-amber-soft'],
								default => ['class' => 'type-info', 'icon' => 'paper-plane', 'label' => 'Dikirim', 'bg' => 'bg-blue-soft'],
							};
						@endphp
						<article class="notification-item{{ $notification->is_read ? '' : ' is-unread' }}">
							<span class="notification-item-icon {{ $meta['bg'] }}">
								<x-icon name="{{ $meta['icon'] }}" />
							</span>
							<div class="notification-item-copy">
								<div class="notification-meta-top">
									<span class="notification-badge-type {{ $meta['class'] }}">{{ $meta['label'] }}</span>
									<time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
								</div>
								<strong>{{ $notification->judul }}</strong>
								<p>{{ $notification->pesan }}</p>
								<form action="{{ route('notifikasi.read', $notification) }}" method="POST">
									@csrf
									<button class="student-link" type="submit">Lihat aspirasi <x-icon name="arrow-right" /></button>
								</form>
							</div>
							@if (!$notification->is_read)
								<span class="notification-unread" role="img" aria-label="Belum dibaca"></span>
							@endif
						</article>
					@empty
						<div class="student-empty-state">
							<span class="student-empty-icon"><x-icon name="bell" /></span>
							<h3>Belum ada notifikasi</h3>
							<p>Pemberitahuan akan muncul di sini setelah aspirasi kamu dikirim atau diperbarui.</p>
							<a class="button button-primary" href="{{ route('aspirasi-saya') }}">Lihat aspirasi saya</a>
						</div>
					@endforelse
				</div>
				{{ $notifications->links() }}
			</section>
		</main>
	</div>
@endsection
