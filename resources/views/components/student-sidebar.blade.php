@props(['active' => 'dashboard'])

@php
	$studentName = auth()->user()?->name ?? 'Siswa';
	$studentInitials = strtoupper(substr($studentName, 0, 2));
	$unreadNotificationsCount = auth()->user()?->notifikasis()->where('is_read', false)->count() ?? 0;
	$menuItems = [
		['key' => 'dashboard', 'label' => 'Dashboard', 'href' => url('/dashboard'), 'icon' => 'gauge-high'],
		['key' => 'kirim', 'label' => 'Kirim Aspirasi', 'href' => url('/kirim-aspirasi'), 'icon' => 'paper-plane'],
		['key' => 'aspirasi', 'label' => 'Aspirasi Saya', 'href' => url('/aspirasi-saya'), 'icon' => 'rectangle-list'],
		['key' => 'notifikasi', 'label' => 'Notifikasi', 'href' => url('/notifikasi'), 'icon' => 'bell'],
		['key' => 'profil', 'label' => 'Profil', 'href' => route('profil'), 'icon' => 'user'],
	];
@endphp

<div class="student-mobilebar">
	<a class="student-mobilebar-brand" href="{{ url('/dashboard') }}" aria-label="SuaraSekolah, dashboard siswa">
		<span class="student-brand-icon">
			<x-icon name="paper-plane" />
		</span>
		<span class="student-mobilebar-name">Suara<span>Sekolah</span></span>
	</a>

	<button class="student-menu-toggle" type="button" aria-expanded="false" aria-controls="studentSidebar" aria-label="Buka menu navigasi">
		<span></span>
		<span></span>
		<span></span>
	</button>
</div>

<div class="student-sidebar-overlay" data-student-overlay hidden></div>

<aside class="student-sidebar" id="studentSidebar" aria-label="Navigasi siswa">
	<div class="student-sidebar-top">
		<a class="student-brand" href="{{ url('/dashboard') }}" aria-label="SuaraSekolah, dashboard siswa">
			<span class="student-brand-icon">
				<x-icon name="paper-plane" />
			</span>
			<span class="student-brand-copy">
				<strong>Suara<span>Sekolah</span></strong>
				<small>Portal Siswa</small>
			</span>
		</a>

		<nav class="student-nav" aria-label="Menu dashboard">
			<span class="student-nav-label">Menu</span>
			@foreach ($menuItems as $item)
				<a class="student-nav-item {{ $active === $item['key'] ? 'is-active' : '' }}" href="{{ $item['href'] }}" @if ($active === $item['key']) aria-current="page" @endif>
					<x-icon name="{{ $item['icon'] }}" variant="outline" />
					<span>{{ $item['label'] }}</span>
					@if ($item['key'] === 'notifikasi' && $unreadNotificationsCount > 0)
						<span class="student-notification-dot" role="img" aria-label="Ada notifikasi belum dibaca"></span>
					@endif
				</a>
			@endforeach
		</nav>
	</div>

	<div class="student-sidebar-bottom">
		<div class="student-sidebar-user">
			<span class="student-sidebar-avatar" aria-hidden="true">{{ $studentInitials }}</span>
			<span class="student-sidebar-user-copy">
				<strong>{{ $studentName }}</strong>
				<small>Siswa terverifikasi</small>
			</span>
		</div>

		<a class="student-nav-item student-back-home" href="{{ route('home') }}">
			<x-icon name="house" variant="outline" />
			<span>Lihat Web Depan</span>
		</a>

		<form class="student-logout-form" action="{{ route('logout') }}" method="POST">
			@csrf
			<button class="student-nav-item student-logout" type="submit">
				<x-icon name="arrow-right-from-bracket" variant="outline" />
				<span>Keluar</span>
			</button>
		</form>
	</div>
</aside>

@push('scripts')
	<script>
		(() => {
			if (window.__studentMobileNavInit) return;
			window.__studentMobileNavInit = true;

			const sidebar = document.getElementById('studentSidebar');
			const toggle = document.querySelector('.student-menu-toggle');
			const overlay = document.querySelector('[data-student-overlay]');
			if (!sidebar || !toggle || !overlay) return;

			const setOpen = (open) => {
				sidebar.classList.toggle('is-open', open);
				toggle.classList.toggle('is-active', open);
				toggle.setAttribute('aria-expanded', String(open));
				overlay.hidden = !open;
				document.body.style.overflow = open ? 'hidden' : '';
			};

			toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
			overlay.addEventListener('click', () => setOpen(false));
			document.addEventListener('keydown', (e) => {
				if (e.key === 'Escape' && sidebar.classList.contains('is-open')) setOpen(false);
			});
		})();
	</script>
@endpush
