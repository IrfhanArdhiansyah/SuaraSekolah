@extends('layouts.app')

@section('title', 'Daftar Akun Siswa | SuaraSekolah')
@section('body-class', 'register-page')

@section('content')
    <main class="login-shell">
        {{-- Sisi Kiri: Hero Visual & Keuntungan Akun --}}
        <section class="login-intro register-intro" aria-labelledby="register-intro-title">
            <div class="login-intro-bg-overlay"></div>

            <div class="login-intro-header">
                <a class="login-brand login-brand-light" href="{{ route('home') }}" aria-label="SuaraSekolah, kembali ke beranda">
                    <span class="login-brand-icon-wrap">
                        <x-icon name="paper-plane" />
                    </span>
                    <span class="login-brand-copy">
                        <strong>Suara<span>Sekolah</span></strong>
                        <small>Aspirasi Digital Siswa</small>
                    </span>
                </a>

                <a class="login-back-home" href="{{ route('home') }}">
                    <x-icon name="arrow-left" />
                    <span>Beranda</span>
                </a>
            </div>

            <div class="login-intro-copy">
                <span class="auth-pill-badge">
                    <x-icon name="user-plus" />
                    Pendaftaran Siswa Baru
                </span>

                <h1 id="register-intro-title">
                    Langkah Kecilmu,<br>
                    <span>Awal Kemajuan Sekolah.</span>
                </h1>

                <p>
                    Daftarkan akun siswamu secara gratis dan jadilah bagian dari siswa aktif yang peduli pada kenyamanan fasilitas dan mutu lingkungan belajar.
                </p>

                <div class="auth-feature-pills">
                    <span class="auth-feature-pill">
                        <x-icon name="bolt" /> Daftar &lt; 1 Menit
                    </span>
                    <span class="auth-feature-pill">
                        <x-icon name="shield-halved" /> Privasi Siswa Aman
                    </span>
                    <span class="auth-feature-pill">
                        <x-icon name="bell" /> Notifikasi Otomatis
                    </span>
                </div>
            </div>

            <div class="login-intro-quote-card">
                <div class="quote-header">
                    <div class="quote-avatar-group">
                        <span class="quote-dot"></span>
                        <strong>Keuntungan Memiliki Akun</strong>
                    </div>
                </div>

                <div class="auth-perks-container">
                    <div class="auth-perk-item">
                        <x-icon name="circle-check" />
                        <div>
                            <strong>Penyampaian Aspirasi Cepat</strong>
                            <p>Sampaikan kritik, saran fasilitas, atau ide kreatif tanpa prosedur rumit.</p>
                        </div>
                    </div>

                    <div class="auth-perk-item">
                        <x-icon name="circle-check" />
                        <div>
                            <strong>Pantau Progres Tindak Lanjut</strong>
                            <p>Dapatkan update notifikasi saat aspirasimu diverifikasi dan dikerjakan tim sekolah.</p>
                        </div>
                    </div>

                    <div class="auth-perk-item">
                        <x-icon name="circle-check" />
                        <div>
                            <strong>100% Bebas Rasa Khawatir</strong>
                            <p>Identitasmu terlindungi secara profesional tanpa memengaruhi nilai akademik.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Sisi Kanan: Form Card Registrasi --}}
        <section class="login-main" aria-labelledby="register-title">
            <div class="login-panel register-panel">
                <div class="login-panel-top">
                    <div class="auth-card-header-row">
                        <div class="auth-card-avatar" aria-hidden="true">
                            <x-icon name="user-plus" />
                        </div>
                        <div class="auth-card-brand-pill">
                            <x-icon name="paper-plane" />
                            <span>SuaraSekolah</span>
                        </div>
                    </div>
                    <h2 id="register-title" class="auth-card-title">Buat Akun Siswa</h2>
                    <p class="auth-card-subtitle">Lengkapi data di bawah ini untuk mulai menyampaikan aspirasimu.</p>
                </div>

                @if (session('error'))
                    <div class="auth-alert auth-alert-error" role="alert">
                        <x-icon name="circle-exclamation" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" class="login-form">
                    @csrf

                    <div class="login-field">
                        <label for="name">Nama Lengkap Siswa</label>
                        <div class="login-input-wrap @error('name') has-error @enderror">
                            <x-icon name="user" class="input-icon" />
                            <input id="name" name="name" value="{{ old('name') }}" type="text"
                                placeholder="Masukkan nama lengkapmu" autocomplete="name" required autofocus>
                        </div>
                        @error('name')
                            <small class="auth-error-msg"><x-icon name="circle-info" /> {{ $message }}</small>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label for="email">Alamat Email Sekolah / Pribadi</label>
                        <div class="login-input-wrap @error('email') has-error @enderror">
                            <x-icon name="envelope" class="input-icon" />
                            <input id="email" name="email" value="{{ old('email') }}" type="email"
                                placeholder="nama@siswa.sch.id" autocomplete="email" required>
                        </div>
                        @error('email')
                            <small class="auth-error-msg"><x-icon name="circle-info" /> {{ $message }}</small>
                        @enderror
                    </div>

                    <div class="login-field">
                        <div class="field-label-row">
                            <label for="password">Kata Sandi</label>
                            <span class="field-hint-text">Minimal 8 karakter</span>
                        </div>
                        <div class="login-input-wrap @error('password') has-error @enderror">
                            <x-icon name="lock" class="input-icon" />
                            <input id="password" name="password" type="password" placeholder="Buat kata sandi aman"
                                autocomplete="new-password" required>
                            <button class="password-toggle" type="button" data-password-toggle aria-controls="password"
                                aria-label="Tampilkan password" aria-pressed="false">
                                <x-icon name="eye" class="icon-eye" />
                                <x-icon name="eye-slash" class="icon-eye-off" />
                            </button>
                        </div>
                        @error('password')
                            <small class="auth-error-msg"><x-icon name="circle-info" /> {{ $message }}</small>
                        @enderror
                    </div>

                    <button class="login-submit" type="submit">
                        <span>Daftar Akun Sekarang</span>
                        <x-icon name="arrow-right" />
                    </button>
                </form>

                <div class="login-register-prompt">
                    <p>
                        Sudah memiliki akun siswa?
                        <a class="auth-switch-link" href="{{ route('login') }}">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
@endsection
