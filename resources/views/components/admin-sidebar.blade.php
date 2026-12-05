@props(['active' => 'dashboard'])

@php
	$adminName = auth()->user()?->name ?? 'Administrator';
	$adminInitials = strtoupper(substr($adminName, 0, 2));
	$menuItems = [
		['key' => 'dashboard', 'label' => 'Kelola Aspirasi', 'href' => route('admin.dashboard'), 'icon' => 'inbox'],
		['key' => 'unit', 'label' => 'Unit Penanganan', 'href' => route('admin.unit.index'), 'icon' => 'tools'],
		['key' => 'kategori', 'label' => 'Kategori', 'href' => route('admin.kategori.index'), 'icon' => 'tag'],
		['key' => 'pengguna', 'label' => 'Pengguna', 'href' => route('admin.pengguna.index'), 'icon' => 'users'],
	];
@endphp

<div class="student-mobilebar">
	<a class="student-mobilebar-brand" href="{{ route('admin.dashboard') }}" aria-label="SuaraSekolah, panel admin">
		<span class="student-brand-icon">
			<x-icon name="shield-halved" />
		</span>
		<span class="student-mobilebar-name">Suara<span>Admin</span></span>
	</a>

	<button class="student-menu-toggle" type="button" aria-expanded="false" aria-controls="studentSidebar" aria-label="Buka menu navigasi">
		<span></span>
		<span></span>
		<span></span>
	</button>
</div>

<div class="student-sidebar-overlay" data-student-overlay hidden></div>

<aside class="student-sidebar" id="studentSidebar" aria-label="Navigasi admin">
	<div class="student-sidebar-top">
		<a class="student-brand" href="{{ route('admin.dashboard') }}" aria-label="SuaraSekolah, panel admin">
			<span class="student-brand-icon">
				<x-icon name="shield-halved" />
			</span>
			<span class="student-brand-copy">
				<strong>Suara<span>Sekolah</span></strong>
				<small>Panel Admin</small>
			</span>
		</a>

		<nav class="student-nav" aria-label="Menu admin">
			<span class="student-nav-label">Kelola</span>
			@foreach ($menuItems as $item)
				<a class="student-nav-item {{ $active === $item['key'] ? 'is-active' : '' }}" href="{{ $item['href'] }}" @if ($active === $item['key']) aria-current="page" @endif>
					<x-icon name="{{ $item['icon'] }}" />
					<span>{{ $item['label'] }}</span>
				</a>
			@endforeach
		</nav>
	</div>

	<div class="student-sidebar-bottom">
		<div class="student-sidebar-user">
			<span class="student-sidebar-avatar" aria-hidden="true">{{ $adminInitials }}</span>
			<span class="student-sidebar-user-copy">
				<strong>{{ $adminName }}</strong>
				<small>Administrator</small>
			</span>
		</div>

		<a class="student-nav-item student-back-home" href="{{ route('home') }}">
			<x-icon name="house" />
			<span>Lihat Web Depan</span>
		</a>

		<form class="student-logout-form" action="{{ route('logout') }}" method="POST">
			@csrf
			<button class="student-nav-item student-logout" type="submit">
				<x-icon name="arrow-right-from-bracket" />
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
