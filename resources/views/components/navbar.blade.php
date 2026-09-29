<style>
	.school-navbar {
		position: sticky;
		z-index: 20;
		top: 0;
		min-height: 60px;
		padding-block: 0;
		border-bottom: 1px solid #e2e8f0;
		background: #fff;
	}

	.school-navbar__inner {
		position: relative;
		min-height: 60px;
		padding-inline: clamp(16px, 3.5vw, 64px);
	}

	.school-navbar__brand {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		margin: 0;
		padding: 0;
		color: #1769c2;
		text-decoration: none;
	}

	.school-navbar__icon {
		display: grid;
		width: 32px;
		height: 32px;
		flex: 0 0 32px;
		place-items: center;
		border-radius: 9px;
		background: #2387ed;
	}

	.school-navbar__icon svg {
		width: 23px;
		height: 23px;
		fill: none;
		stroke: #fff;
		stroke-linecap: round;
		stroke-linejoin: round;
		stroke-width: 1.8;
	}

	.school-navbar__brand-copy {
		display: grid;
		gap: 3px;
		line-height: 1.2;
	}

	.school-navbar__brand-copy strong {
		font-size: 14px;
		font-weight: 700;
	}

	.school-navbar__brand-copy small {
		color: #718096;
		font-size: 10px;
	}

	.school-navbar__menu {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
	}

	.school-navbar__menu .navbar-nav {
		align-items: center;
		gap: clamp(12px, 2vw, 32px);
	}

	.school-navbar__menu .nav-link {
		position: relative;
		display: flex;
		min-height: 36px;
		align-items: center;
		padding: 0;
		color: #52627b;
		font-size: 13px;
		white-space: nowrap;
		transition: color .15s ease;
	}

	.school-navbar__menu .nav-link:hover,
	.school-navbar__menu .nav-link.is-active {
		color: #176fc9;
	}

	.school-navbar__menu .nav-link.is-active::after {
		position: absolute;
		right: 0;
		bottom: 0;
		left: 0;
		height: 2px;
		border-radius: 3px 3px 0 0;
		background: #2387ed;
		content: '';
	}

	.school-navbar__login {
		min-width: 76px;
		min-height: 34px;
		border-radius: 7px;
		background: #2387ed;
		color: #fff;
		font-size: 12px;
		font-weight: 600;
		transition: background-color .15s ease;
	}

	.school-navbar__login:hover,
	.school-navbar__login:focus {
		background: #3790f0;
		color: #fff;
	}

	.school-navbar__toggler {
		display: none;
	}

	@media (max-width: 991px) {
		.school-navbar,
		.school-navbar__inner {
			min-height: 60px;
		}

		.school-navbar__inner {
			flex-wrap: wrap;
			padding-inline: 16px;
		}

		.school-navbar__toggler {
			display: inline-flex;
			order: 3;
			margin-left: 12px;
		}

		.school-navbar__login {
			margin-left: auto;
		}

		.school-navbar__menu {
			position: static;
			order: 4;
			width: 100%;
			transform: none;
		}

		.school-navbar__menu .navbar-nav {
			justify-content: center;
			gap: 24px;
		}

		.school-navbar__menu .nav-link {
			min-height: 40px;
			font-size: 13px;
		}
	}

	@media (max-width: 575px) {
		.school-navbar__inner {
			padding: 8px 12px;
		}

		.school-navbar__icon {
			width: 30px;
			height: 30px;
			flex-basis: 30px;
		}

		.school-navbar__brand {
			gap: 9px;
		}

		.school-navbar__brand-copy strong {
			font-size: 14px;
		}

		.school-navbar__brand-copy small {
			font-size: 10px;
		}

		.school-navbar__login {
			min-width: 68px;
			min-height: 32px;
			font-size: 11px;
		}

		.school-navbar__menu .navbar-nav {
			align-items: stretch;
			gap: 0;
			padding-top: 8px;
		}

		.school-navbar__menu .nav-link {
			min-height: 36px;
			justify-content: center;
		}

		.school-navbar__menu .nav-link.is-active::after {
			right: 25%;
			left: 25%;
		}
	}
</style>

<header class="navbar navbar-expand-lg school-navbar">
	<div class="container-fluid school-navbar__inner">
		<a class="navbar-brand school-navbar__brand" href="{{ route('home') }}#beranda" aria-label="SuaraSekolah, Beranda">
			<span class="school-navbar__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24">
					<path d="M5 5.5h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-8l-5 3v-3.2a2 2 0 0 1-3-1.8v-9a2 2 0 0 1 2-2Z" />
					<path d="M7.5 10h9M7.5 13.5h6" />
				</svg>
			</span>
			<span class="school-navbar__brand-copy">
				<strong>SuaraSekolah</strong>
				<small>Aspirasi Digital</small>
			</span>
		</a>

		<button class="navbar-toggler school-navbar__toggler" type="button" data-bs-toggle="collapse"
			data-bs-target="#school-navbar-menu" aria-controls="school-navbar-menu" aria-expanded="false"
			aria-label="Buka navigasi">
			<span class="navbar-toggler-icon"></span>
		</button>

		<nav class="collapse navbar-collapse school-navbar__menu" id="school-navbar-menu" aria-label="Navigasi utama">
			<div class="navbar-nav">
				<a class="nav-link is-active" href="{{ route('home') }}#beranda">Beranda</a>
				<a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a>
				<a class="nav-link" href="{{ route('home') }}#carakerja">Cara Kerja</a>
				<a class="nav-link" href="{{ route('home') }}#aspirasi">Aspirasi</a>
			</div>
		</nav>

		<a class="btn school-navbar__login" href="{{ route('home') }}#login">Masuk</a>
	</div>
</header>
    