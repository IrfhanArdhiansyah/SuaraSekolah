@extends('layouts.app')

@section('title', 'Masuk ke Akun | SuaraSekolah')
@section('body-class', 'login-page')

@section('content')
    <main class="login-shell">
        {{-- Sisi Kiri: Hero Visual & Testimonial --}}
        <section class="login-intro" aria-labelledby="login-intro-title">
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
                    <x-icon name="shield-halved" />
                    Portal Resmi Aspirasi Siswa
                </span>

                <h1 id="login-intro-title">
                    Suarakan Aspirasimu,<br>
                    <span>Wujudkan Perubahan Nyata.</span>
                </h1>

                <p>
                    Masuk ke akun siswamu untuk menyampaikan aspirasi, memantau proses tindak lanjut sarana prasarana, dan berkontribusi aktif memajukan sekolah.
                </p>

                <div class="auth-feature-pills">
                    <span class="auth-feature-pill">
                        <x-icon name="lock" /> 100% Aman &amp; Terlindungi
                    </span>
                    <span class="auth-feature-pill">
                        <x-icon name="bolt" /> Respon &lt; 24 Jam
                    </span>
                    <span class="auth-feature-pill">
                        <x-icon name="chart-line" /> Pantau Realtime
                    </span>
                </div>
            </div>

            <div class="login-intro-quote-card">
                <div class="quote-header">
                    <div class="quote-avatar-group">
                        <span class="quote-dot"></span>
                        <strong>1.450+ Siswa Telah Bersuara</strong>
                    </div>
                    <span class="quote-rating" aria-label="Rating 5 dari 5 bintang">
                        <x-icon name="star" />
                        <x-icon name="star" />
                        <x-icon name="star" />
                        <x-icon name="star" />
                        <x-icon name="star" />
                    </span>
                </div>
                <p class="quote-text">
                    "Setiap keluhan fasilitas kelas dan lab langsung ditanggapi pihak sekolah dengan cepat dan transparan. Nyata hasilnya!"
                </p>
            </div>
        </section>

        {{-- Sisi Kanan: Form Card Masuk --}}
        <section class="login-main" aria-labelledby="login-title">
            <div class="login-panel">
                <div class="login-panel-top">
                    <div class="auth-card-header-row">
                        <div class="auth-card-avatar" aria-hidden="true">
                            <x-icon name="arrow-right-to-bracket" />
                        </div>
                        <div class="auth-card-brand-pill">
                            <x-icon name="paper-plane" />
                            <span>SuaraSekolah</span>
                        </div>
                    </div>
                    <h2 id="login-title" class="auth-card-title">Masuk ke Akun</h2>
                    <p class="auth-card-subtitle">Selamat datang kembali! Masukkan email dan kata sandi akun siswamu.</p>
                </div>

                @if (session('error'))
                    <div class="auth-alert auth-alert-error" role="alert">
                        <x-icon name="circle-exclamation" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="auth-alert auth-alert-success" role="alert">
                        <x-icon name="circle-check" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="login-form">
                    @csrf

                    <div class="login-field">
                        <label for="email">Alamat Email Siswa</label>
                        <div class="login-input-wrap @error('email') has-error @enderror">
                            <x-icon name="envelope" class="input-icon" />
                            <input id="email" name="email" value="{{ old('email') }}" type="email"
                                placeholder="nama@siswa.sch.id" autocomplete="email" required autofocus>
                        </div>
                        @error('email')
                            <small class="auth-error-msg"><x-icon name="circle-info" /> {{ $message }}</small>
                        @enderror
                    </div>

                    <div class="login-field">
                        <div class="field-label-row">
                            <label for="password">Kata Sandi</label>
                            <a class="forgot-link" href="{{ route('home') }}#faq">Bantuan Masuk</a>
                        </div>
                        <div class="login-input-wrap @error('password') has-error @enderror">
                            <x-icon name="lock" class="input-icon" />
                            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi"
                                autocomplete="current-password" required>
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

                    <div class="login-options">
                        <label class="remember-option" for="remember">
                            <input id="remember" name="remember" type="checkbox">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button class="login-submit" type="submit">
                        <span>Masuk ke Akun</span>
                        <x-icon name="arrow-right" />
                    </button>
                </form>

                <div class="login-register-prompt">
                    <p>
                        Belum memiliki akun siswa?
                        <a class="auth-switch-link" href="{{ route('register') }}">Daftar sekarang gratis</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
@endsection
