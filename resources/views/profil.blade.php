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
						<strong>{{ $user->created_at?->translatedFormat('d F Y') ?? '—' }}</strong>
					</div>
				</div>
			</section>
		</main>
	</div>
@endsection
