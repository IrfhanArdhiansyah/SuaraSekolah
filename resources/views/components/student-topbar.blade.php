@props([
	'title',
	'subtitle' => null,
	'eyebrow' => null,
	'eyebrowIcon' => null,
])

<header class="student-topbar">
	<div class="student-topbar-copy">
		@if ($eyebrow)
			<span class="student-eyebrow">
				@if ($eyebrowIcon)
					<x-icon name="{{ $eyebrowIcon }}" />
				@endif
				{{ $eyebrow }}
			</span>
		@endif
		<h1>{{ $title }}</h1>
		@if ($subtitle)
			<p>{{ $subtitle }}</p>
		@endif
	</div>

	<div class="student-topbar-actions">
		{{ $slot }}

		<div class="student-profile">
			<div class="student-avatar-circle">
				<span>{{ strtoupper(substr(auth()->user()?->name ?? 'Siswa', 0, 2)) }}</span>
			</div>
			<div class="student-profile-copy">
				<strong>{{ auth()->user()?->name ?? 'Siswa' }}</strong>
				<small><x-icon name="graduation-cap" /> Siswa terverifikasi</small>
			</div>
		</div>
	</div>
</header>
