@extends('layouts.app')

@section('title', 'Profil Saya | SuaraSekolah')
@section('body-class', 'student-dashboard-page')

@php
	$user = auth()->user();
	$userInitials = collect(explode(' ', trim($user->name)))
		->filter()
		->take(2)
		->map(fn ($part) => mb_substr($part, 0, 1))
		->implode('');
	$accountRole = $user->role === 'admin' ? 'Administrator' : 'Siswa';
@endphp

@section('content')
	<div class="student-layout">
		<x-student-sidebar active="profil" />

		<main class="student-main">
			<x-student-topbar
				eyebrow="Akun saya"
				eyebrow-icon="user"
				title="Profil pengguna"
				subtitle="Informasi akun yang digunakan untuk mengakses SuaraSekolah."
			>
				<a class="button button-secondary student-topbar-cta" href="{{ route('dashboard') }}">
					<x-icon name="arrow-left" />
					<span>Kembali ke dashboard</span>
				</a>
			</x-student-topbar>

			<x-flash-alert />

			<section class="student-panel profile-panel" aria-labelledby="profile-heading">
				<div class="profile-summary">
					<div class="profile-avatar" aria-hidden="true">{{ $userInitials }}</div>
					<div class="profile-summary-copy">
						<p class="profile-kicker">{{ $accountRole }}</p>
						<h2 id="profile-heading">{{ $user->name }}</h2>
						<p>{{ $user->email }}</p>
					</div>
				</div>

				<div class="profile-details" aria-label="Detail akun">
					<div class="profile-detail-row">
						<span class="profile-detail-label"><x-icon name="user" /> Nama lengkap</span>
						<strong>{{ $user->name }}</strong>
					</div>
					<div class="profile-detail-row">
						<span class="profile-detail-label"><x-icon name="envelope" /> Email</span>
						<strong>{{ $user->email }}</strong>
					</div>
					<div class="profile-detail-row">
						<span class="profile-detail-label"><x-icon name="users" /> Tipe akun</span>
						<strong>{{ $accountRole }}</strong>
					</div>
					<div class="profile-detail-row">
						<span class="profile-detail-label"><x-icon name="circle-check" /> Status email</span>
						<strong class="profile-email-status {{ $user->email_verified_at ? 'is-verified' : 'is-unverified' }}">
							{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum diverifikasi' }}
						</strong>
					</div>
					<div class="profile-detail-row">
						<span class="profile-detail-label"><x-icon name="calendar" /> Bergabung sejak</span>
						<strong>{{ $user->created_at?->translatedFormat('d F Y') ?? 'Belum tersedia' }}</strong>
					</div>
				</div>

				<form class="profile-edit-form" method="POST" action="{{ route('profil.update') }}">
					@csrf
					@method('PATCH')

					<div class="profile-edit-heading">
						<h3>Edit profil</h3>
						<p>Perbarui nama atau gunakan kata sandi baru jika diperlukan.</p>
					</div>

					<div class="profile-edit-grid">
						<div class="profile-edit-field">
							<label for="name">Nama lengkap</label>
							<input
								id="name"
								name="name"
								type="text"
								value="{{ old('name', $user->name) }}"
								minlength="3"
								maxlength="255"
								required
								autocomplete="name"
							>
							@error('name')
								<p class="profile-field-error">{{ $message }}</p>
							@enderror
						</div>

						<div class="profile-edit-field">
							<label for="current_password">Password saat ini</label>
							<div class="profile-password-wrap">
								<input
									id="current_password"
									name="current_password"
									type="password"
									autocomplete="current-password"
									aria-describedby="password-help"
								>
								<button
									class="password-toggle"
									type="button"
									data-password-toggle
									aria-controls="current_password"
									aria-label="Tampilkan password saat ini"
									aria-pressed="false"
								>
									<x-icon name="eye" class="icon-eye" />
									<x-icon name="eye-off" class="icon-eye-off" />
								</button>
							</div>
							@error('current_password')
								<p class="profile-field-error">{{ $message }}</p>
							@enderror
						</div>

						<div class="profile-edit-field">
							<label for="password">Password baru</label>
							<div class="profile-password-wrap">
								<input
									id="password"
									name="password"
									type="password"
									minlength="8"
									autocomplete="new-password"
									aria-describedby="password-help"
								>
								<button
									class="password-toggle"
									type="button"
									data-password-toggle
									aria-controls="password"
									aria-label="Tampilkan password baru"
									aria-pressed="false"
								>
									<x-icon name="eye" class="icon-eye" />
									<x-icon name="eye-off" class="icon-eye-off" />
								</button>
							</div>
							<p class="profile-field-help" id="password-help">Kosongkan semua kolom password jika tidak ingin mengganti password.</p>
							@error('password')
								<p class="profile-field-error">{{ $message }}</p>
							@enderror
						</div>

						<div class="profile-edit-field">
							<label for="password_confirmation">Konfirmasi password baru</label>
							<div class="profile-password-wrap">
								<input
									id="password_confirmation"
									name="password_confirmation"
									type="password"
									minlength="8"
									autocomplete="new-password"
								>
								<button
									class="password-toggle"
									type="button"
									data-password-toggle
									aria-controls="password_confirmation"
									aria-label="Tampilkan konfirmasi password baru"
									aria-pressed="false"
								>
									<x-icon name="eye" class="icon-eye" />
									<x-icon name="eye-off" class="icon-eye-off" />
								</button>
							</div>
						</div>
					</div>

					<div class="profile-edit-actions">
						<button class="button button-primary" type="submit">Simpan perubahan</button>
					</div>
				</form>
			</section>
		</main>
	</div>
@endsection
